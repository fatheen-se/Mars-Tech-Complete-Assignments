import re, os

base = "C:/Users/hp pavillion 15/Desktop/Mars-Tech-Assignments/Artificial-Intelligence-Assignments"
files = {
    "cluster.csv": ".cloud-attachments/7b3be031ed6862196f29733a8deef852fbc951c63890e85d18cf88f0ffeb852c.txt",
    "Mall_Customers.csv": ".cloud-attachments/5f02abaa172e60e4599af9482d5ed5b8d3e381f3e2b0351a9227bde5d47f0373.txt",
}
for out, src in files.items():
    path = os.path.join(base, src)
    rows = []
    with open(path, encoding="utf-8") as f:
        for line in f:
            line = line.strip()
            if not line.startswith("|"):
                continue
            if re.match(r"^\|\s*-+", line):
                continue
            cells = [c.strip() for c in line.strip().strip("|").split("|")]
            if not cells or all(c == "" for c in cells):
                continue
            rows.append(cells)
    # write CSV
    import csv
    outp = os.path.join(base, "Assignment-09 (Cluster Algorithm)", out)
    os.makedirs(os.path.dirname(outp), exist_ok=True)
    with open(outp, "w", newline="", encoding="utf-8") as f:
        w = csv.writer(f)
        for r in rows:
            w.writerow(r)
    print(out, "rows:", len(rows))
PY = os.path.join(base, "_convert.py")
print("done")
