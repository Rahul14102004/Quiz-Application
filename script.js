let time = 20;
const timer = document.getElementById("timer");

setInterval(() => {
  if(time > 0){
    time--;
    timer.innerText = time;
  }
},1000);
