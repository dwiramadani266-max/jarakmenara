import os
from PIL import Image

src_path = r"C:\Users\Dani\.gemini\antigravity-ide\brain\ca7f55d9-9fbc-45b3-8e46-6664de836553\media__1785984844898.jpg"
out_img_dir = r"c:\laragon\www\jarakmenara-master-dev-branch\public\img"
out_images_dir = r"c:\laragon\www\jarakmenara-master-dev-branch\public\images"
brain_dir = r"C:\Users\Dani\.gemini\antigravity-ide\brain\ca7f55d9-9fbc-45b3-8e46-6664de836553"

os.makedirs(out_img_dir, exist_ok=True)
os.makedirs(out_images_dir, exist_ok=True)

img = Image.open(src_path).convert("RGBA")
width, height = img.size
pixels = img.load()

visited = set()
queue = []

def is_bg(r, g, b):
    return r >= 230 and g >= 230 and b >= 230

for x in range(width):
    r, g, b, a = pixels[x, 0]
    if is_bg(r, g, b):
        queue.append((x, 0))
        visited.add((x, 0))
    r, g, b, a = pixels[x, height - 1]
    if is_bg(r, g, b):
        queue.append((x, height - 1))
        visited.add((x, height - 1))

for y in range(height):
    r, g, b, a = pixels[0, y]
    if is_bg(r, g, b):
        queue.append((0, y))
        visited.add((0, y))
    r, g, b, a = pixels[width - 1, y]
    if is_bg(r, g, b):
        queue.append((width - 1, y))
        visited.add((width - 1, y))

idx = 0
neighbors = [(-1,0), (1,0), (0,-1), (0,1)]

while idx < len(queue):
    cx, cy = queue[idx]
    idx += 1
    
    for dx, dy in neighbors:
        nx, ny = cx + dx, cy + dy
        if 0 <= nx < width and 0 <= ny < height:
            if (nx, ny) not in visited:
                r, g, b, a = pixels[nx, ny]
                if is_bg(r, g, b):
                    visited.add((nx, ny))
                    queue.append((nx, ny))

for x, y in visited:
    r, g, b, a = pixels[x, y]
    pixels[x, y] = (r, g, b, 0)

out_path_1 = os.path.join(out_img_dir, "logo-tulungagung.png")
out_path_2 = os.path.join(out_images_dir, "logo-tulungagung.png")
out_path_brain = os.path.join(brain_dir, "logo-tulungagung.png")

img.save(out_path_1, "PNG")
img.save(out_path_2, "PNG")
img.save(out_path_brain, "PNG")

print("Saved logo-tulungagung.png successfully!")
print("Visited (transparent) pixels count:", len(visited))
