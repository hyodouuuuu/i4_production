const fs = require("fs");
const path = require("path");
const glob = require("glob");

// Simple regex-based CSS class extractor
const viewsDir = "E:\\htdocs\\i4indonesia\\production_hosting_juni26\\resources\\views";

function walkDir(dir) {
  const files = [];
  try {
    const entries = fs.readdirSync(dir, { withFileTypes: true });
    for (const e of entries) {
      const full = path.join(dir, e.name);
      if (e.isDirectory()) files.push(...walkDir(full));
      else if (e.name.endsWith(".blade.php")) files.push(full);
    }
  } catch (e) {}
  return files;
}

const files = walkDir(viewsDir);
const allClasses = new Set();

for (const f of files) {
  const content = fs.readFileSync(f, "utf-8");
  // Find class="..." and class='...'
  const matches = content.matchAll(/class=["\']([^"\']+)["\']/g);
  for (const m of matches) {
    for (const cls of m[1].split(/\s+/)) {
      if (cls.trim()) allClasses.add(cls.trim());
    }
  }
}

// Process classes
const classes = [...allClasses].sort();
const responsive = ["sm:", "md:", "lg:", "xl:", "2xl:"];
const pseudo = ["hover:", "focus:", "active:", "disabled:", "group-hover:", "focus-within:"];

// Filter: remove responsive/pseudo classes for the base set (we'll handle separately)
const baseClasses = classes.filter(c => !responsive.some(p => c.startsWith(p)) && !pseudo.some(p => c.startsWith(p)));

// Debug output
console.log("TOTAL_UNIQUE_CLASSES:", classes.length);
console.log("BASE_CLASSES:", baseClasses.length);
