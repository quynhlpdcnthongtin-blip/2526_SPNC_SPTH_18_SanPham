let score = 0;
let redCount = 0;
let paused = false;
let correctAnswer = "";
let isLastRedApple = false;
let startTime;
let timerInterval;

const game = document.getElementById("game");
const basket = document.getElementById("basket");
const scoreBox = document.getElementById("score");

function startTimer(){
  startTime = Date.now();

  timerInterval = setInterval(() => {
    const timerEl = document.getElementById("play_time");
    if(!timerEl) return;

    let now = Date.now();
    let seconds = Math.floor((now - startTime) / 1000);
    timerEl.innerText = "Thời gian: " + seconds + " giây";
  }, 1000);
}

let posX = 0;
let speed = 5;

let keys = {
  left: false,
  right: false
};

document.addEventListener("keydown", e => {
  if(e.key === "ArrowLeft") keys.left = true;
  if(e.key === "ArrowRight") keys.right = true;
});

document.addEventListener("keyup", e => {
  if(e.key === "ArrowLeft") keys.left = false;
  if(e.key === "ArrowRight") keys.right = false;
});

function moveBasket(){
  if(keys.left && posX > 0){
    posX -= speed;
  }

  if(keys.right && posX < (game.offsetWidth - basket.offsetWidth)){
    posX += speed;
  }

  basket.style.transform = `translateX(${posX}px)`;

  requestAnimationFrame(moveBasket);
}

moveBasket();

/* VA CHẠM */
function isCatch(apple) {
  let ax = apple.offsetLeft;
  let ay = apple.offsetTop;
  let aw = apple.offsetWidth;
  let ah = apple.offsetHeight;

  let basketRect = basket.getBoundingClientRect();
  let gameRect = game.getBoundingClientRect();
  let bx = basketRect.left - gameRect.left;
  let by = basketRect.top - gameRect.top;
  let bw = basketRect.width;
  let bh = basketRect.height;

  return (
    ax < bx + bw &&
    ax + aw > bx &&
    ay < by + bh &&
    ay + ah > by
  );
}

function createApple(type) {
  if (paused) return;

  let apple = document.createElement("div");
  apple.className = "apple " + type;
  apple.style.left = Math.random() * (game.offsetWidth - 40) + "px";
  apple.style.top = "0px";

  game.appendChild(apple);

  let fall = setInterval(() => {

    if (paused) return;

    apple.style.top = (apple.offsetTop + 5) + "px";

    if (isCatch(apple)) {
      clearInterval(fall);
      apple.remove();

      if (type === "red") {
        redCount++;
        if (redCount === 20) isLastRedApple = true;

        paused = true;
        loadQuestion();
      }

      if (type === "green") score -= 2;
      if (type === "yellow") score += 2;

      updateScore();
    }

    if (apple.offsetTop > game.offsetHeight) {
      clearInterval(fall);
      apple.remove();
    }

  }, 30);
}

setInterval(() => createApple("red"), 1000);
setInterval(() => createApple("green"), 5000);
setInterval(() => {
  if (redCount > 0 && redCount % 4 === 0) {
    createApple("yellow");
  }
}, 3000);

function loadQuestion() {
  fetch("get_question.php")
    .then(res => res.json())
    .then(q => {
      console.log("BTN A:", q.a);

      if(!q || q.error){
        alert("Chưa có câu hỏi!");
        return;
      }

      correctAnswer = q.correct;

      document.getElementById("questionText").innerText = q.question;
      document.getElementById("btnA").innerText = q.a;
      document.getElementById("btnB").innerText = q.b;
      document.getElementById("btnC").innerText = q.c;
      document.getElementById("btnD").innerText = q.d;

      let box = document.getElementById("questionBox");
      box.style.display = "block";

      setTimeout(() => {
        box.classList.add("show");
      }, 10);
    })
    .catch(err => {
      console.error("Fetch lỗi:", err);
    });
}

function answer(choice) {

  let userAnswer = choice.toUpperCase();
  let rightAnswer = correctAnswer.toUpperCase();

  let correctSound = document.getElementById("correctSound");
  let wrongSound = document.getElementById("wrongSound");

  let sound = localStorage.getItem("sound");

  if (userAnswer === rightAnswer) {
    score += 5;

    if(sound !== "off"){
      correctSound.currentTime = 0;
      correctSound.play();
    }

  } else {

    if(sound !== "off"){
      wrongSound.currentTime = 0;
      wrongSound.play();
    }
  }

  paused = false;

  let box = document.getElementById("questionBox");
  box.classList.remove("show");

  setTimeout(() => {
    box.style.display = "none";
  }, 300);

  updateScore();

  if (isLastRedApple) {
    clearInterval(timerInterval);
    let endTime = Date.now();
    let playTime = Math.floor((endTime - startTime) / 1000);

    window.location = "save_score.php?score=" + score + "&time=" + playTime;
  }
}

function updateScore() {
  scoreBox.innerText = "Điểm: " + score;
}

document.addEventListener("DOMContentLoaded", () => {
  startTimer();

  let bg = document.getElementById("bgMusic");
  let sound = localStorage.getItem("sound");

  if(sound !== "off"){
    bg.volume = 0.3;
    document.addEventListener("click", () => {
      bg.play().catch(()=>{});
    }, { once: true });
  } else {
    bg.pause();
  }
});