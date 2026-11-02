// Traz do kole-react (a referência visual) o que o kole-laravel copia dele:
// - o CSS compilado (dist/estilos.css), as fontes e a ponte do Tailwind;
// - os SVGs dos ícones registrados no kole-react (mesmos nomes do Lucide).
//
// Uso (na pasta do kole-laravel, com o kole-react já compilado):
//   node scripts/sincronizar-kole-react.mjs            # usa ../kole-react
//   KOLE_REACT=/caminho/do/kole-react node scripts/sincronizar-kole-react.mjs
//
// Rode depois de `npm run build` no kole-react. O resultado vai para o git do
// kole-laravel: o pacote Composer não depende do npm na instalação.
import { copyFileSync, existsSync, mkdirSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import { join, resolve } from 'node:path';
import { pathToFileURL } from 'node:url';

const RAIZ = resolve(import.meta.dirname, '..');
const KOLE_REACT = resolve(process.env.KOLE_REACT ?? join(RAIZ, '../kole-react'));
const DIST = join(KOLE_REACT, 'dist');

if (!existsSync(join(DIST, 'estilos.css'))) {
  console.error(`sincronizar: ${DIST}/estilos.css não existe. Rode "npm run build" no kole-react antes.`);
  process.exit(1);
}

const versao = JSON.parse(readFileSync(join(KOLE_REACT, 'package.json'), 'utf8')).version;

// ---------- CSS e fontes ----------
const DESTINO_CSS = join(RAIZ, 'resources/css/kole-react');
mkdirSync(join(DESTINO_CSS, 'fonts'), { recursive: true });

const cabecalho = `/* Cópia do @celke/kole-react ${versao} (dist/estilos.css). NÃO edite aqui:
   gerado por scripts/sincronizar-kole-react.mjs. Regras só do Blade ficam em ../blade.css. */\n`;
writeFileSync(join(DESTINO_CSS, 'estilos.css'), cabecalho + readFileSync(join(DIST, 'estilos.css'), 'utf8'));
copyFileSync(join(DIST, 'tailwind.css'), join(DESTINO_CSS, 'tailwind.css'));
for (const arquivo of readdirSync(join(DIST, 'fonts'))) {
  copyFileSync(join(DIST, 'fonts', arquivo), join(DESTINO_CSS, 'fonts', arquivo));
}

// ---------- ícones ----------
const fonteIcone = readFileSync(join(KOLE_REACT, 'src/utils/Icone.tsx'), 'utf8');
const bloco = fonteIcone.match(/const ICONES[^=]*=\s*\{([\s\S]*?)\n\};/);
if (!bloco) throw new Error('sincronizar: não achei o mapa ICONES em src/utils/Icone.tsx');
const nomes = [...bloco[1].matchAll(/^\s*'?([a-z0-9-]+)'?\s*:/gm)].map((m) => m[1]);

const PASTA_LUCIDE = join(KOLE_REACT, 'node_modules/lucide-react/dist/esm/icons');
const versaoLucide = JSON.parse(readFileSync(join(KOLE_REACT, 'node_modules/lucide-react/package.json'), 'utf8')).version;

const escapar = (v) => String(v).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const desenhar = (no) =>
  no
    .map(([tag, atributos]) => {
      const attrs = Object.entries(atributos)
        .filter(([k]) => k !== 'key')
        .map(([k, v]) => `${k}="${escapar(v)}"`)
        .join(' ');
      return `<${tag} ${attrs}/>`;
    })
    .join('');

const linhas = [];
for (const nome of nomes) {
  let arquivo = join(PASTA_LUCIDE, `${nome}.mjs`);
  if (!existsSync(arquivo)) throw new Error(`sincronizar: ícone "${nome}" não encontrado em ${PASTA_LUCIDE}`);
  // nome antigo do Lucide: o arquivo só reexporta o ícone novo
  const alias = readFileSync(arquivo, 'utf8').match(/export \{ default \} from '\.\/([^']+)'/);
  if (alias) arquivo = join(PASTA_LUCIDE, alias[1]);
  const { __iconData } = await import(pathToFileURL(arquivo).href);
  // o PHP guarda entre aspas simples: escapa \ e '
  const svg = desenhar(__iconData.node).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
  linhas.push(`    '${nome}' => '${svg}',`);
}

writeFileSync(
  join(RAIZ, 'resources/icones/lucide.php'),
  `<?php

// Ícones do Lucide ${versaoLucide} (https://lucide.dev, licença ISC — veja LICENSE-lucide.txt),
// os mesmos registrados no @celke/kole-react ${versao}. NÃO edite aqui: gerado por
// scripts/sincronizar-kole-react.mjs. Para outros ícones, use Icones::registrar() no app.

return [
${linhas.join('\n')}
];
`,
);
copyFileSync(join(KOLE_REACT, 'node_modules/lucide-react/LICENSE'), join(RAIZ, 'resources/icones/LICENSE-lucide.txt'));

console.log(`sincronizar: CSS do kole-react ${versao} e ${nomes.length} ícone(s) do Lucide ${versaoLucide} copiados.`);
