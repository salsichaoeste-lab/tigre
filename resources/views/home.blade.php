@extends('layouts.app')

@section('content')
    <div class="phone-mock">
        <div class="status-bar">
            <span>9:41</span>
            <span><i class="fa-solid fa-signal"></i> <i class="fa-solid fa-wifi"></i> <i class="fa-solid fa-battery-full"></i></span>
        </div>

        <div class="app-header">
                <div class="header-top">
                <div class="logo">Tigre da Sorte </div>
                <div class="header-icons">
                    <i class="fa-regular fa-bell"></i>
                    <i class="fa-regular fa-circle-question"></i>
                </div>
            </div>
            <div class="balance-chip" id="globalBalance">
                <span class="label"><i class="fa-regular fa-credit-card"></i> Saldo</span>
                <span class="value">R$ 2.458,90</span>
                <span class="actions">
                    <i class="fa-solid fa-plus" id="depositBtn"></i>
                    <i class="fa-solid fa-arrow-right-from-bracket" id="withdrawBtn"></i>
                </span>
            </div>
            <div class="tab-bar">
                <div class="tab active" data-tab="home"><i class="fa-solid fa-house"></i>Home</div>
                <div class="tab" data-tab="bicho"><i class="fa-solid fa-paw"></i>Jogo do Bicho</div>
                <div class="tab" data-tab="casino"><i class="fa-solid fa-dice"></i>Cassino</div>
                <div class="tab" data-tab="profile"><i class="fa-regular fa-user"></i>Perfil</div>
            </div>
        </div>

        <div class="page-container" id="pageContainer">
            <!-- PÁGINA INÍCIO -->
            <div class="page active-page" id="homePage">
                <div style="background:#082033; color:white; border-radius:24px; padding:18px 20px; margin-bottom:18px; display:flex; align-items:center; justify-content:space-between;">
                    <div><strong style="font-size:16px;">Jogos populares</strong><br><span style="opacity:0.85; font-size:13px;">Explore cassinos e jogos disponíveis</span></div>
                    <img src="/img/login.jpeg" alt="logo" style="height:40px; opacity:0.9;">
                </div>

                <div style="display:flex; justify-content:space-between; margin:16px 0 10px;">
                    <h4>🔥 Crash & Casino</h4>
                    <span style="color:#2563eb;">ver todos</span>
                </div>
                    <div id="homeGamesGrid" class="game-grid" style="grid-template-columns:1fr 1fr;">
                        <div class="loading-spinner"><i class="fa-solid fa-circle-notch fa-spin"></i> Carregando jogos...</div>
                    </div>
            </div>

            <!-- PÁGINA JOGO DO BICHO -->
            <div class="page" id="bichoPage">
                <h3 style="margin-bottom:16px;"><i class="fa-solid fa-paw" style="color:#e03a4e;"></i> Jogo do Bicho</h3>

                <div class="bicho-subtabs" style="display:flex; gap:8px; margin-bottom:12px;">
                    <div class="bicho-tab active" data-bicho-tab="bilhetes" style="padding:10px 14px; border-radius:12px; background:#13294b; color:white; font-weight:700; cursor:pointer;">Bilhetes</div>
                    <div class="bicho-tab" data-bicho-tab="sorteios" style="padding:10px 14px; border-radius:12px; background:#eef3fa; color:#13294b; font-weight:700; cursor:pointer;">Sorteios</div>
                </div>

                <div id="bichoBilhetes" class="bicho-section active-section">
                    <div id="bichoContainer">
                        <div class="loading-spinner"><i class="fa-solid fa-circle-notch fa-spin"></i> Carregando bilhetes...</div>
                    </div>
                </div>

                <div id="bichoSorteios" class="bicho-section" style="display:none;">
                    <div id="bichoSorteiosContainer">
                        <div class="loading-spinner"><i class="fa-solid fa-circle-notch fa-spin"></i> Carregando sorteios...</div>
                    </div>
                </div>
            </div>

            <!-- PÁGINA CASSINO -->
            <div class="page" id="casinoPage">
                <h3 style="margin-bottom:16px;"><i class="fa-regular fa-gem" style="color:#b8860b;"></i> Jogos de cassino</h3>
                <div id="casinoGamesGrid" class="game-grid" style="grid-template-columns:1fr 1fr;">
                    <div class="loading-spinner"><i class="fa-solid fa-circle-notch fa-spin"></i> Carregando jogos...</div>
                </div>
                <div style="background:#ffd966; border-radius:26px; padding:18px; margin-top:20px;">
                    <span style="font-weight:800;">🎁 Bônus de boas-vindas</span><br>
                    <span>Gire 50 rodadas grátis</span>
                </div>
            </div>

            <!-- PÁGINA PERFIL -->
            <div class="page" id="profilePage">
                <div class="profile-header">
                    <div class="avatar"><i class="fa-regular fa-user"></i></div>
                    <div><h3>João Silva</h3><span>joao.s@email.com</span><br><small>membro desde 2024</small></div>
                </div>
                <div style="background:white; border-radius:20px; padding:16px; margin-bottom:20px;">
                    <p><i class="fa-regular fa-credit-card"></i> ID: 4872CCB</p>
                    <p><i class="fa-regular fa-clock"></i> Último acesso: agora</p>
                </div>
                <h4>📋 Histórico de apostas</h4>
                <div class="history-item"><span>FLA x FLU</span> <span>R$ 50 <span style="color:green;">ganhou</span></span></div>
                <div class="history-item"><span>MCI x RMA</span> <span>R$ 20 <span style="color:red">perdeu</span></span></div>
                <div class="history-item"><span>Aviator</span> <span>R$ 10 <span style="color:green;">R$ 240</span></span></div>
                <div style="margin-top:24px;">
                    <button style="background:#13294b; color:white; border:none; border-radius:30px; padding:14px; width:100%; font-weight:bold;">Configurações</button>
                </div>
            </div>
        </div>

        <!-- MODAIS: detalhe do animal e modal de aposta -->
        <div id="modalBackdrop" class="modal-backdrop" style="display:none;">
            <div class="modal" id="animalModal" style="display:none;">
                <button class="modal-close" id="animalModalClose">×</button>
                <div id="animalModalContent"></div>
            </div>

            <div class="modal" id="betModal" style="display:none;">
                <button class="modal-close" id="betModalClose">×</button>
                <div id="betModalContent"></div>
            </div>
        </div>

        <div class="footer-pwa">
            <i class="fa-solid fa-arrow-up-from-bracket"></i> instalar app • <i class="fa-regular fa-bell"></i> notificações ativas
        </div>
    </div>
@endsection
