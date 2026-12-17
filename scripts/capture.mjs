// Captures pleine page du site (1280 px) et comparaison côte à côte avec la maquette.
// Usage : npm run dev (serveur PHP, dans un autre terminal), puis
//   node scripts/capture.mjs              → toutes les pages
//   node scripts/capture.mjs accueil      → une seule page
// Sorties : .captures/<page>.png et .captures/<page>-comparaison.png
import { chromium } from "playwright";
import { mkdir } from "node:fs/promises";
import { readFileSync } from "node:fs";

const BASE = process.env.BASE_URL ?? "http://localhost:8090";
const WIDTH = Number(process.env.WIDTH ?? 1280);

const PAGES = {
  accueil: { url: "/", maquette: "01-accueil" },
  presentation: { url: "/presentation/", maquette: "02-presentation" },
  parcours: { url: "/parcours/", maquette: "03-parcours" },
  services: { url: "/services/", maquette: "04-services" },
  gemmes: { url: "/services/gemmes/", maquette: "05-gemmes" },
  accompagnement: { url: "/services/accompagnement-de-projet/", maquette: "06-accompagnement-de-projet" },
  bibliotheque: { url: "/bibliotheque/", maquette: "07-bibliotheque" },
  civisme: { url: "/bibliotheque/civisme/" },
  questions: { url: "/questions/", maquette: "08-questions" },
  contact: { url: "/contact/", maquette: "09-contact" },
  // Version anglaise : comparée à la maquette française (même gabarit, textes différents).
  "en-accueil": { url: "/en/", maquette: "01-accueil" },
  "en-presentation": { url: "/en/about/", maquette: "02-presentation" },
  "en-parcours": { url: "/en/background/", maquette: "03-parcours" },
  "en-services": { url: "/en/services/", maquette: "04-services" },
  "en-gemmes": { url: "/en/services/gemstones/", maquette: "05-gemmes" },
  "en-accompagnement": { url: "/en/services/project-support/", maquette: "06-accompagnement-de-projet" },
  "en-bibliotheque": { url: "/en/library/", maquette: "07-bibliotheque" },
  "en-civisme": { url: "/en/library/civic-engagement/" },
  "en-questions": { url: "/en/questions/", maquette: "08-questions" },
  "en-contact": { url: "/en/contact/", maquette: "09-contact" },
};

const only = process.argv.slice(2);
const targets = Object.entries(PAGES).filter(([key]) => !only.length || only.includes(key));

await mkdir(".captures", { recursive: true });

const browser = await chromium.launch().catch(() => chromium.launch({ channel: "chrome" }));
const page = await browser.newPage({ viewport: { width: WIDTH, height: 900 } });

for (const [key, { url, maquette }] of targets) {
  await page.goto(BASE + url, { waitUntil: "networkidle" });
  await page.evaluate(async () => {
    await document.fonts.ready;
    // La maquette montre les blocs repliables ouverts (ex. « Parcours complet »).
    document.querySelectorAll("details").forEach((d) => (d.open = true));
    const images = [...document.images];
    images.forEach((img) => (img.loading = "eager"));
    for (let y = 0; y < document.body.scrollHeight; y += 600) {
      window.scrollTo(0, y);
      await new Promise((r) => setTimeout(r, 40));
    }
    window.scrollTo(0, 0);
    await Promise.all(images.map((img) => img.decode().catch(() => null)));
  });
  await page.waitForLoadState("networkidle");
  // L'en-tête fixe doit apparaître une seule fois en haut de la capture.
  await page.addStyleTag({ content: ".site-header{position:absolute!important}" });
  const shot = `.captures/${key}.png`;
  await page.screenshot({ path: shot, fullPage: true });

  if (WIDTH === 1280 && maquette) {
    const ref = readFileSync(`docs/maquette/${maquette}.webp`).toString("base64");
    const site = readFileSync(shot).toString("base64");
    const compare = await browser.newPage({ viewport: { width: 2580, height: 900 } });
    await compare.setContent(`<body style="margin:0;display:flex;gap:20px;background:#c00;align-items:flex-start">
      <img src="data:image/webp;base64,${ref}" width="1280"><img src="data:image/png;base64,${site}" width="1280"></body>`);
    await compare.screenshot({ path: `.captures/${key}-comparaison.png`, fullPage: true });
    await compare.close();
  }
  console.log(`✓ ${key}`);
}

await browser.close();
