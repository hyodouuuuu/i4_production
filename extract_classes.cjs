const fs = require("fs");
const path = require("path");

function walkDir(dir) {
  let files = [];
  try {
    for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
      const full = path.join(dir, e.name);
      if (e.isDirectory()) files = files.concat(walkDir(full));
      else if (e.name.endsWith(".blade.php")) files.push(full);
    }
  } catch (e) {}
  return files;
}

const files = walkDir("E:\\htdocs\\i4indonesia\\production_hosting_juni26\\resources\\views");
const allClasses = new Set();

for (const f of files) {
  const content = fs.readFileSync(f, "utf-8");
  const matches = content.matchAll(/class=["\']([^"\']+)["\']/g);
  for (const m of matches) {
    for (const cls of m[1].split(/\s+/)) {
      if (cls.trim()) allClasses.add(cls.trim());
    }
  }
}

const sorted = [...allClasses].sort();
for (const c of sorted) console.log(c);
console.error("TOTAL:", sorted.length);
