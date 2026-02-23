(function() {
    // Estado da aplicação (apostas esportivas removidas)
    let balance = 2458.90;

    // Elementos DOM
    const balanceSpan = document.querySelector('.balance-chip .value');
    const bichoContainer = document.getElementById('bichoContainer');
    const tabs = document.querySelectorAll('.tab');
    const pages = {
        home: document.getElementById('homePage'),
        bicho: document.getElementById('bichoPage'),
        casino: document.getElementById('casinoPage'),
        profile: document.getElementById('profilePage')
    };

    // Atualizar exibição do saldo
    function updateBalanceDisplay() {
        if (balanceSpan) {
            balanceSpan.innerText = `R$ ${balance.toFixed(2).replace('.', ',')}`;
        }
    }

    // Carregar lista de sorteios (demo)
    function loadBichoSorteios() {
        const container = document.getElementById('bichoSorteiosContainer');
        if (!container) return;
        const draws = [
            { id: 1, date: '23/02/2026 20:00', result: '01 05 12 23' },
            { id: 2, date: '24/02/2026 10:00', result: null },
            { id: 3, date: '24/02/2026 16:00', result: null }
        ];

        let html = '<div style="display:flex;flex-direction:column;gap:10px;">';
        draws.forEach(d => {
            html += `
                <div style="background:white;padding:12px;border-radius:12px;display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <div style="font-weight:800">Sorteio #${d.id}</div>
                        <div style="color:#6b7f9c;font-size:13px">${d.date}</div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-weight:800">${d.result ? d.result : 'Aguardando'}</div>
                        ${d.result ? '<small style="color:green">Finalizado</small>' : '<small style="color:#6b7f9c">Próximo</small>'}
                    </div>
                </div>
            `;
        });
        html += '</div>';

        container.innerHTML = html;
    }

    // Alterna entre subseções do Jogo do Bicho
    function showBichoSection(section) {
        const bilhetes = document.getElementById('bichoBilhetes');
        const sorteios = document.getElementById('bichoSorteios');
        document.querySelectorAll('.bicho-tab').forEach(t => t.classList.remove('active'));
        const activeTab = document.querySelector(`.bicho-tab[data-bicho-tab="${section}"]`);
        if (activeTab) activeTab.classList.add('active');

        if (section === 'sorteios') {
            if (bilhetes) bilhetes.style.display = 'none';
            if (sorteios) sorteios.style.display = 'block';
            loadBichoSorteios();
        } else {
            if (bilhetes) bilhetes.style.display = 'block';
            if (sorteios) sorteios.style.display = 'none';
            loadBicho();
            loadBilhetes();
        }
    }

    // Sports betting removed: no fetch/render functions

    // Home odds removed

    // Carregar conteúdo do Jogo do Bicho via API (DB-driven)
    async function loadBicho() {
        if (!bichoContainer) return;
        bichoContainer.innerHTML = '<div class="loading-spinner"><i class="fa-solid fa-circle-notch fa-spin"></i> Carregando bilhetes...</div>';
        try {
            const res = await fetch('/api/bicho/animals');
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const animals = await res.json();
            if (!animals || animals.length === 0) {
                bichoContainer.innerHTML = '<div class="error-message">Nenhum animal cadastrado.</div>';
                return;
            }

            let html = '<div class="game-grid" style="grid-template-columns:1fr 1fr;">';
            animals.forEach(a => {
                const img = a.thumbnail || '/img/bicho/default.png';
                html += `
                    <div class="game-tile bicho-tile" data-animal-id="${a.id}" data-animal-code="${a.code}">
                        ${img ? `<div class="bicho-thumb"><img class="bicho-img" src="${img}" alt="${a.name}" /></div>` : '<div class="bicho-thumb"><i class="fa-solid fa-paw"></i></div>'}
                        <span style="display:block;font-weight:800;">${a.name}</span>
                        <small style="display:block;opacity:0.8;">Código ${a.code || '—'}</small>
                    </div>
                `;
            });
            html += '</div>';
            html += '<div style="margin-top:16px;"><button id="bichoQuickBet" style="width:100%;padding:12px;border-radius:12px;background:#13294b;color:white;border:none;font-weight:700">Apostar R$10 no animal selecionado</button></div>';

            bichoContainer.innerHTML = html;

            const quickBtn = document.getElementById('bichoQuickBet');
            if (quickBtn) {
                quickBtn.addEventListener('click', function() {
                    const selected = document.querySelector('.bicho-tile.selected');
                    if (!selected) { alert('Selecione um animal antes de apostar'); return; }
                    if (!(window.App && window.App.authenticated)) { window.location = '/login'; return; }
                    if (balance < 10) { alert('Saldo insuficiente'); return; }
                    balance -= 10;
                    updateBalanceDisplay();
                    const code = selected.getAttribute('data-animal-code');
                    alert(`✅ Aposta de R$10 no animal ${code} registrada (demo)`);
                });
            }
        } catch (e) {
            console.error('Failed to load bicho animals', e);
            bichoContainer.innerHTML = '<div class="error-message">Erro ao carregar animais</div>';
        }
    }

    // Fetch and render PlayFivers games into a given grid element
    async function loadPlayFiversGames(targetId, limit = 6) {
        const grid = document.getElementById(targetId);
        if (!grid) return;
        grid.innerHTML = '<div class="loading-spinner"><i class="fa-solid fa-circle-notch fa-spin"></i> Carregando jogos...</div>';
        try {
            const res = await fetch('/api/playfivers/games?limit=' + encodeURIComponent(limit));
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            // Expecting array of games or object with data
            const games = Array.isArray(data) ? data : (data.data || []);
            if (!games || games.length === 0) {
                grid.innerHTML = '<div class="error-message">Nenhum jogo disponível</div>';
                return;
            }
            let html = '';
            games.slice(0, limit).forEach(g => {
                const thumb = g.image || g.thumbnail || g.icon || '/img/game-default.png';
                const title = g.name || g.title || g.game_code || 'Game';
                const provider = g.provider || g.vendor || '';
                const code = g.id || g.game_code || title.replace(/\s+/g, '_');
                html += `
                    <div class="game-tile" data-game-code="${code}" data-provider="${provider}">
                        <div class="bicho-thumb"><img class="bicho-img" src="${thumb}" alt="${title}"/></div>
                        <span style="display:block;font-weight:800;">${title}</span>
                        <small style="display:block;opacity:0.7">${provider}</small>
                        <div style="margin-top:8px;"><button class="btn btn-primary launch-game-btn" data-game-code="${code}" style="width:100%;padding:8px;border-radius:10px;border:none;background:#0f63d0;color:#fff;font-weight:700">Jogar</button></div>
                    </div>
                `;
            });
            grid.innerHTML = html;
            // attach click handlers to open/launch game if desired
            // attach click handlers: tile click focuses tile; launch button triggers game launch
            grid.querySelectorAll('.game-tile').forEach(tile => {
                tile.addEventListener('click', () => {
                    // visual focus
                    document.querySelectorAll('#' + targetId + ' .game-tile').forEach(t => t.classList.remove('selected'));
                    tile.classList.add('selected');
                });
            });

            grid.querySelectorAll('.launch-game-btn').forEach(btn => {
                btn.addEventListener('click', async (e) => {
                    e.stopPropagation();
                    if (!(window.App && window.App.authenticated)) { window.location = '/login'; return; }
                    const gameCode = btn.getAttribute('data-game-code');
                    const provider = btn.closest('.game-tile')?.getAttribute('data-provider') || '';
                    const amountStr = prompt('Valor para iniciar (R$):', '10');
                    const amount = parseFloat((amountStr || '').replace(',', '.')) || 0;
                    if (amount <= 0) { alert('Informe um valor válido'); return; }
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch('/games/launch', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({ game_id: gameCode, provider: provider, amount: amount })
                        });
                        const json = await res.json();
                        if (!res.ok) {
                            alert('Erro ao iniciar jogo: ' + (json.message || JSON.stringify(json)));
                            return;
                        }
                        if (json.data && json.data.launch_url) {
                            window.open(json.data.launch_url, '_blank');
                        } else if (json.launch_url) {
                            window.open(json.launch_url, '_blank');
                        } else {
                            alert('Sessão criada. ID: ' + (json.data?.session_id || json.session_id || '—'));
                        }
                    } catch (err) {
                        console.error('Launch error', err);
                        alert('Erro ao comunicar com o servidor.');
                    }
                });
            });
        } catch (e) {
            console.error('Failed to load PlayFivers games', e);
            grid.innerHTML = '<div class="error-message">Erro ao carregar jogos</div>';
        }
    }

    // Sport chips removed — no delegated listener needed

    // Listener para sub-abas do Jogo do Bicho
    document.addEventListener('click', function(e) {
        const bt = e.target.closest && e.target.closest('.bicho-tab');
        if (!bt) return;
        e.preventDefault();
        const tabId = bt.getAttribute('data-bicho-tab') || 'bilhetes';
        showBichoSection(tabId);
    });

    // Delegated listener para cliques em tiles do Bicho (abre modal com detalhes)
    document.addEventListener('click', function(e) {
        const tile = e.target.closest && e.target.closest('.bicho-tile');
        if (!tile) return;
        const name = tile.querySelector('span')?.innerText || tile.getAttribute('data-animal-name') || '';
        const code = tile.getAttribute('data-animal-code') || '';
        openAnimalModal({ name: name.trim(), code });
    });

    // Modal helpers
    function openBackdrop() {
        const bd = document.getElementById('modalBackdrop');
        if (bd) bd.style.display = 'flex';
    }
    function closeBackdrop() {
        const bd = document.getElementById('modalBackdrop');
        if (bd) bd.style.display = 'none';
        const am = document.getElementById('animalModal'); if (am) am.style.display='none';
        const bm = document.getElementById('betModal'); if (bm) bm.style.display='none';
    }

    function openAnimalModal(animal) {
        const content = document.getElementById('animalModalContent');
        if (!content) return;
        const imageMap = {
            'Avestruz': '/img/bicho/avestruz.jpg',
            'Águia': '/img/bicho/aguia.jpg',
            'Aguia': '/img/bicho/aguia.jpg',
            'Burro': '/img/bicho/burro.jpg',
            'Borboleta': '/img/bicho/borboleta.jpg'
        };
        const descMap = {
            'Avestruz': 'Avestruz — símbolo de velocidade e força.',
            'Águia': 'Águia — famosa por sua visão aguçada e imponência.',
            'Burro': 'Burro — associado a resistência e trabalho.',
            'Borboleta': 'Borboleta — leveza e transformação.'
        };
        const img = imageMap[animal.name] || '';
        const desc = descMap[animal.name] || 'Informações não disponíveis.';

        content.innerHTML = `
            <div class="bicho-thumb">${img ? `<img class="bicho-img" src="${img}" alt="${animal.name}" />` : '<i class="fa-solid fa-paw"></i>'}</div>
            <div class="modal-title">${animal.name} <small style="font-weight:700">${animal.code}</small></div>
            <div class="modal-sub">${desc}</div>
            <div style="display:flex;gap:8px;margin-top:8px;">
                <button class="btn btn-primary" id="betThisAnimal">Apostar neste bicho</button>
                <button class="btn btn-secondary" id="closeAnimalModal">Fechar</button>
            </div>
        `;

        openBackdrop();
        const am = document.getElementById('animalModal'); if (am) am.style.display='block';

        // attach actions
        setTimeout(() => {
            const b = document.getElementById('betThisAnimal');
            if (b) b.addEventListener('click', () => { openBetModal(animal); });
            const c = document.getElementById('closeAnimalModal');
            if (c) c.addEventListener('click', closeBackdrop);
        }, 50);
    }

    function openBetModal(animal) {
        const content = document.getElementById('betModalContent');
        if (!content) return;
        const banks = [
            { id: 'b1', name: 'Banca Central' },
            { id: 'b2', name: 'Banca do Norte' },
            { id: 'b3', name: 'Banca Paulista' }
        ];
        const schedules = ['08:00','10:00','12:00','16:00','20:00'];

        let bankOptions = '';
        banks.forEach(b => bankOptions += `<option value="${b.id}">${b.name}</option>`);
        let schedOptions = '';
        schedules.forEach(s => schedOptions += `<option value="${s}">${s}</option>`);

        content.innerHTML = `
            <div class="modal-title">Apostar em ${animal.name}</div>
            <div class="modal-sub">Código ${animal.code}</div>
            <div class="field">Banca:<br><select id="betBank">${bankOptions}</select></div>
            <div class="field">Horário:<br><select id="betSchedule">${schedOptions}</select></div>
            <div class="field">Valor (R$):<br><input id="betAmount" type="number" min="1" value="10" style="width:100%;padding:8px;border-radius:8px;border:1px solid #e3eef8"/></div>
            <div style="display:flex;gap:8px;margin-top:8px;">
                <button class="btn btn-primary" id="confirmBet">Confirmar aposta</button>
                <button class="btn btn-secondary" id="cancelBet">Cancelar</button>
            </div>
        `;

        // switch modals
        const am = document.getElementById('animalModal'); if (am) am.style.display='none';
        openBackdrop();
        const bm = document.getElementById('betModal'); if (bm) bm.style.display='block';

        setTimeout(() => {
            const confirm = document.getElementById('confirmBet');
            const cancel = document.getElementById('cancelBet');
            if (cancel) cancel.addEventListener('click', closeBackdrop);
            if (confirm) confirm.addEventListener('click', () => {
                const bank = document.getElementById('betBank').value;
                const schedule = document.getElementById('betSchedule').value;
                const amount = parseFloat(document.getElementById('betAmount').value) || 0;
                if (amount <= 0) { alert('Informe um valor válido'); return; }
                if (amount > balance) { alert('Saldo insuficiente'); return; }
                // persistir aposta em localStorage
                const bet = {
                    id: Date.now(),
                    ts: new Date().toISOString(),
                    animal: animal.name,
                    code: animal.code,
                    bank,
                    schedule,
                    amount
                };
                const raw = localStorage.getItem('bicho_bets');
                const arr = raw ? JSON.parse(raw) : [];
                arr.unshift(bet);
                localStorage.setItem('bicho_bets', JSON.stringify(arr));
                // cobrar saldo
                balance -= amount;
                updateBalanceDisplay();
                closeBackdrop();
                // atualizar bilhetes se estiver visível
                loadBilhetes();
                alert('Aposta registrada (demo)');
            });
        }, 50);
    }

    // fechar modais ao clicar no backdrop fora da modal
    document.getElementById('modalBackdrop')?.addEventListener('click', function(e) {
        if (e.target === this) closeBackdrop();
    });
    // fallback delegated listener in case element wasn't present at load
    document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'modalBackdrop') closeBackdrop();
    });

    // fechar botões principais (delegation because buttons are generated)
    document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'animalModalClose') closeBackdrop();
        if (e.target && e.target.id === 'betModalClose') closeBackdrop();
    });

    // carregar e renderizar bilhetes (apostas) feitos
    function loadBilhetes() {
        const wrapper = document.getElementById('bichoBilhetes');
        if (!wrapper) return;
        // ensure a bets container exists
        let listContainer = document.getElementById('betsListContainer');
        if (!listContainer) {
            listContainer = document.createElement('div');
            listContainer.id = 'betsListContainer';
            listContainer.style.marginTop = '16px';
            wrapper.appendChild(listContainer);
        }
        const raw = localStorage.getItem('bicho_bets');
        const arr = raw ? JSON.parse(raw) : [];
        if (arr.length === 0) {
            listContainer.innerHTML = '<div class="error-message">Nenhuma aposta registrada ainda.</div>';
            return;
        }
        let html = '<div class="bets-list">';
        arr.forEach(b => {
            html += `
                <div class="bet-item">
                    <div>
                        <div style="font-weight:800">${b.animal} (${b.code})</div>
                        <div style="font-size:12px;color:#6b7f9c">${new Date(b.ts).toLocaleString()}</div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-weight:800">R$ ${b.amount.toFixed(2).replace('.',',')}</div>
                        <div style="font-size:12px;color:#6b7f9c">${b.bank} • ${b.schedule}</div>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        listContainer.innerHTML = html;
    }

    // Gerenciamento de abas
    function activateTab(tabId) {
        tabs.forEach(t => {
            const data = t.getAttribute('data-tab');
            if (data === tabId) {
                t.classList.add('active');
            } else {
                t.classList.remove('active');
            }
        });
        
        Object.keys(pages).forEach(key => {
            pages[key].classList.remove('active-page');
        });
        
        if (pages[tabId]) {
            pages[tabId].classList.add('active-page');
            
            // Carregar dados específicos da aba
            if (tabId === 'bicho') {
                loadBicho();
            } else if (tabId === 'home') {
                    // Home tab: sports betting removed; nothing to load here
            }
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', (e) => {
            e.preventDefault();
            const tabId = tab.getAttribute('data-tab');
            const protectedTabs = ['casino','profile','wallet'];
            if (protectedTabs.includes(tabId) && (!(window.App && window.App.authenticated))) {
                window.location = '/login';
                return;
            }
            activateTab(tabId);
        });
    });

    // Botões de ação (guardados caso elementos não existam in some views)
    const _depositBtn = document.getElementById('depositBtn');
    if (_depositBtn) {
        _depositBtn.addEventListener('click', () => {
            if (!(window.App && window.App.authenticated)) { window.location = '/login'; return; }
            alert('💳 Depósito rápido via PIX (simulação)');
        });
    }

    const _withdrawBtn = document.getElementById('withdrawBtn');
    if (_withdrawBtn) {
        _withdrawBtn.addEventListener('click', () => {
            if (!(window.App && window.App.authenticated)) { window.location = '/login'; return; }
            alert(`💰 Saque disponível: R$ ${balance.toFixed(2)} (demo)`);
        });
    }

    // Botão "Atualizar" no banner — atualiza apenas seção do bicho agora
    const _watchLiveBtn = document.getElementById('watchLiveBtn');
    if (_watchLiveBtn) {
        _watchLiveBtn.addEventListener('click', () => {
            const bichoPageEl = document.getElementById('bichoPage');
            if (bichoPageEl && bichoPageEl.classList.contains('active-page')) {
                loadBicho();
            }
        });
    }

    // Jogos de cassino
    document.querySelectorAll('.game-tile').forEach(tile => {
        tile.addEventListener('click', () => {
            const nome = tile.querySelector('span')?.innerText || 'Jogo';
            if (balance >= 10) {
                balance -= 10;
                alert(`🎮 Abrindo ${nome} - R$10 apostados (demo)`);
            } else {
                alert('⚠️ Saldo baixo');
            }
            updateBalanceDisplay();
        });
    });

    // Inicialização
    updateBalanceDisplay();
    // No sports odds on home; bicho content loads when user opens that tab
    
    // Periodic refresher: update bicho when visible
    setInterval(() => {
        if (document.getElementById('bichoPage').classList.contains('active-page')) {
            loadBicho();
        }
    }, 60000);

    // Load PlayFivers games for home and casino
    loadPlayFiversGames('homeGamesGrid', 4);
    loadPlayFiversGames('casinoGamesGrid', 6);
})();
