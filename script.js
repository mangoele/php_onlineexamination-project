window.startCountdown = function(endDate, el){
  function update(){
    const now = new Date();
    let diff = Math.floor((endDate - now)/1000);
    if(diff <= 0){ el.textContent = 'Time: 00:00'; clearInterval(timer); return; }
    const m = Math.floor(diff/60); const s = diff % 60;
    el.textContent = Timer: ${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')};
  }
  update();
  const timer = setInterval(update,1000);
};