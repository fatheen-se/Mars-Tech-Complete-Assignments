// Automatically tries .jpg, .png, .jpeg, .JPG, .PNG if the primary image extension 404s
document.addEventListener("DOMContentLoaded", function () {
    const extensions = [".jpg", ".png", ".jpeg", ".JPG", ".PNG"];

    document.querySelectorAll("img[data-base]").forEach(function (img) {
        const base = img.getAttribute("data-base");
        let idx = 0;

        img.addEventListener("error", function handleError() {
            idx++;
            if (idx < extensions.length) {
                img.src = base + extensions[idx];
            } else {
                img.removeEventListener("error", handleError);
                const fallback = document.createElement("div");
                fallback.className = "img-missing";
                fallback.textContent = "Missing image in repo: " + base + ".jpg / .png";
                img.replaceWith(fallback);
            }
        });
    });
});