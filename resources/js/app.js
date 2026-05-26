//burger menu fiture
const line = document.getElementById("menu");

line.addEventListener("click", function () {
    line.classList.toggle("menu-active");
});

// play video
const video = document.getElementById("hero-video");

const listVideo = ["/video/hero1.mp4", "/video/hero2.mp4", "/video/hero3.mp4"];

let currentVideo = 0;

video.addEventListener("ended", () => {
    currentVideo++;

    if (currentVideo >= listVideo.length) {
        currentVideo = 0;
    }

    video.src = listVideo[currentVideo];

    video.play();
});
