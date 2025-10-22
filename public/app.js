const symbols = ['1','2','3','4','5','6','7','8','9','10','11','12'];

function $(sel){return document.querySelector(sel)}

function makeDeck(pairs){
  const chosen = symbols.slice(0, pairs);
  const deck = [];
  chosen.forEach(s => { deck.push({symbol: s}); deck.push({symbol: s}); });
  // shuffle
  for(let i=deck.length-1;i>0;i--){
    const j=Math.floor(Math.random()*(i+1));[deck[i],deck[j]]=[deck[j],deck[i]];
  }
  return deck;
}

document.addEventListener('DOMContentLoaded', ()=>{
  const pairsSelect = $('#pairs-select');
  for(let i=3;i<=12;i++) pairsSelect.appendChild(new Option(i,i));

  const topList = $('#top-list');
  function renderTop(){
    topList.innerHTML='';
    (window.__TOP_PLAYERS||[]).forEach(p=>{
      const li = document.createElement('li');
      li.textContent = `${p.name} — meilleur: ${p.scores && p.scores.length? Math.min(...p.scores): '-'} `;
      topList.appendChild(li);
    });
  }
  renderTop();

  let board = $('#game');
  let first=null, second=null, moves=0, pairsFound=0, totalPairs=0;

  function start(){
    const pairs = parseInt(pairsSelect.value);
    totalPairs = pairs;
    const deck = makeDeck(pairs);
    board.innerHTML='';
    board.style.gridTemplateColumns = `repeat(${Math.ceil(Math.sqrt(pairs*2))}, 1fr)`;
    deck.forEach((c, i)=>{
      const el = document.createElement('button');
      el.className='card';
      el.dataset.symbol = c.symbol;
      el.textContent = '';
      el.addEventListener('click', ()=>flip(el));
      board.appendChild(el);
    });
    moves=0;pairsFound=0;first=second=null;
  }

  function flip(el){
    if (el.classList.contains('matched') || el===first) return;
    el.textContent = el.dataset.symbol;
    if (!first) { first = el; return; }
    if (!second) { second = el; moves++;
      if (first.dataset.symbol === second.dataset.symbol){
        first.classList.add('matched'); second.classList.add('matched');
        pairsFound++;
        first=null;second=null;
        if (pairsFound===totalPairs) finish();
      } else {
        setTimeout(()=>{ first.textContent=''; second.textContent=''; first=null; second=null; },700);
      }
    }
  }

  function finish(){
    const name = $('#player-name').value || 'Anonyme';
    alert(`Partie terminée en ${moves} coups`);
    // save score
    fetch('api.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({action:'save', name, moves})})
      .then(r=>r.json()).then(data=>{ window.__TOP_PLAYERS = data.top; renderTop(); });
  }

  $('#start').addEventListener('click', start);
});
