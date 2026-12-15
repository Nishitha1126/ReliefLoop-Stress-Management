document.addEventListener('DOMContentLoaded', () => {
  const navToggle = document.getElementById('navToggle');
  const topNav = document.getElementById('topNav');
  navToggle?.addEventListener('click', () => topNav?.classList.toggle('open'));

  const menuToggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  menuToggle?.addEventListener('click', () => sidebar?.classList.toggle('open'));

  const progress = document.getElementById('assessmentProgress');
  if (progress) {
    const questions = document.querySelectorAll('[data-question]');
    const update = () => {
      const answered = [...questions].filter(q => q.querySelector('input:checked')).length;
      progress.style.width = `${answered / questions.length * 100}%`;
    };
    document.querySelectorAll('[data-question] input').forEach(input => input.addEventListener('change', update));
  }

  const data = window.reliefLoopProgress;
  if (typeof Chart !== 'undefined' && data) {
    const stressCanvas = document.getElementById('stressChart');
    if (stressCanvas) new Chart(stressCanvas, {
      type: 'line',
      data: { labels: data.labels, datasets: [{ label: 'Stress score', data: data.scores, borderColor: '#7c68ae', backgroundColor: 'rgba(124,104,174,.12)', fill: true, tension: .35, pointRadius: 5, pointBackgroundColor: '#fff', pointBorderWidth: 3 }] },
      options: { responsive: true, scales: { y: { beginAtZero: true, max: 30, ticks: { stepSize: 5 } } }, plugins: { legend: { display: false } } }
    });
    const moodCanvas = document.getElementById('moodChart');
    if (moodCanvas) new Chart(moodCanvas, {
      type: 'bar',
      data: { labels: data.moodLabels, datasets: [{ data: data.moods, backgroundColor: ['#9d8ac7','#8fcbb9','#8ebbd9','#f0b59d','#c4afd6','#b5d0a3'], borderRadius: 8 }] },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
  }

  const start = document.getElementById('breathStart');
  if (start) {
    const pause = document.getElementById('breathPause');
    const reset = document.getElementById('breathReset');
    const circle = document.getElementById('breathCircle');
    const phase = document.getElementById('breathPhase');
    const timer = document.getElementById('breathTimer');
    const instruction = document.getElementById('breathInstruction');
    let remaining = 300, phaseElapsed = 0, interval = null, running = false;
    const phases = [
      { name: 'Inhale', seconds: 4, text: 'Breathe in gently', scale: 'scale(1.18)' },
      { name: 'Hold', seconds: 2, text: 'Hold softly', scale: 'scale(1.18)' },
      { name: 'Exhale', seconds: 6, text: 'Breathe out slowly', scale: 'scale(.78)' }
    ];
    let phaseIndex = 0;
    const renderTimer = () => {
      timer.textContent = `${Math.floor(remaining / 60)}:${String(remaining % 60).padStart(2,'0')}`;
    };
    const renderPhase = () => {
      const item = phases[phaseIndex];
      phase.textContent = item.name;
      instruction.textContent = item.text;
      circle.style.transform = item.scale;
    };
    const stop = () => { clearInterval(interval); interval = null; running = false; };
    start.addEventListener('click', () => {
      if (running) return;
      if (remaining === 0) remaining = 300;
      running = true;
      renderPhase();
      interval = setInterval(() => {
        remaining--;
        phaseElapsed++;
        renderTimer();
        if (phaseElapsed >= phases[phaseIndex].seconds) {
          phaseElapsed = 0;
          phaseIndex = (phaseIndex + 1) % phases.length;
          renderPhase();
        }
        if (remaining <= 0) {
          stop();
          remaining = 0;
          renderTimer();
          phase.textContent = 'Complete';
          instruction.textContent = 'Well done. Notice how you feel.';
          circle.style.transform = 'scale(.85)';
        }
      }, 1000);
    });
    pause.addEventListener('click', () => {
      if (!running) return;
      stop();
      instruction.textContent = 'Paused';
    });
    reset.addEventListener('click', () => {
      stop();
      remaining = 300;
      phaseElapsed = 0;
      phaseIndex = 0;
      renderTimer();
      phase.textContent = 'Ready';
      instruction.textContent = "Press start when you're comfortable";
      circle.style.transform = 'scale(.85)';
    });
  }
});
