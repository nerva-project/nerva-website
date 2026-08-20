<?php require_once './version.php'; ?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="NERVA (XNV) — A private, secure, CPU-mineable cryptocurrency. True to Satoshi's vision of 1 CPU = 1 Vote. GPU & ASIC resistant.">
    <meta name="keywords" content="nerva, xnv, cryptocurrency, privacy coin, cpu mining, monero fork, blockchain, decentralized, asic resistant">
    <title>NERVA — Advanced Ideas. Simple Hardware.</title>
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-J46F6TCMGV"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-J46F6TCMGV');
    </script>
    <script src="./js/paperwallet/languages.js"></script>
    <script src="./js/paperwallet/paperwallet.js"></script>
</head>
<body>

<!-- ═══════════════ NAVBAR ═══════════════ -->
<nav class="nav" id="nav">
    <div class="nav-inner">
        <a href="#home" class="nav-brand">
            <span class="nav-brand-text">NERVA</span>
            <span class="nav-brand-sub">XNV</span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>
        <div class="nav-links" id="navLinks">
            <a href="#features">Features</a>
            <a href="#mission">Mission</a>
            <a href="#roadmap">Roadmap</a>
            <a href="#exchanges">Trade</a>
            <a href="#downloads">Downloads</a>
            <a href="#mining">Mine</a>
            <a href="https://docs.nerva.one" target="_blank" rel="noopener">Wiki ↗</a>
            <a href="https://explorer.nerva.one" target="_blank" rel="noopener">Explorer ↗</a>
            <a href="https://map.nerva.one" target="_blank" rel="noopener">Node Map ↗</a>
            <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
                <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
                <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
            </button>
        </div>
    </div>
</nav>

<!-- ═══════════════ HERO ═══════════════ -->
<header class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="container hero-content">
        <div class="hero-badge">
            <span class="pulse"></span>
            <span>Mainnet Live</span>
            <span class="hero-badge-sep">·</span>
            <span>Block Time 60s</span>
            <span class="hero-badge-sep">·</span>
            <span>Max Supply ~18.5M XNV</span>
        </div>
        <h1 class="hero-title">
            <span class="hero-title-line">Private.</span>
            <span class="hero-title-line">Secure.</span>
            <span class="hero-title-line accent">Mineable.</span>
        </h1>
        <p class="hero-subtitle">
            NERVA (XNV) is a private cryptocurrency you can mine on the computer you're using right now.
            GPU and ASIC resistant, it stays true to Satoshi Nakamoto's vision of <strong>1 CPU = 1 Vote</strong>.
        </p>
        <div class="hero-cta">
            <a href="#downloads" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                Download Wallet
            </a>
            <a href="#mining" class="btn btn-ghost">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 2h6M9 2v6.5L4 20a2 2 0 0 0 2 3h12a2 2 0 0 0 2-3l-5-11.5V2"/></svg>
                Start Mining
            </a>
        </div>
        <div class="hero-stats" id="heroStats">
            <div class="hero-stat">
                <span class="hero-stat-num" data-count="18450000">0</span>
                <span class="hero-stat-label">Max Supply (XNV)</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num" data-count="60">0</span>
                <span class="hero-stat-label">Block Time (sec)</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-num" data-count="1">0</span>
                <span class="hero-stat-label">CPU = 1 Vote</span>
            </div>
        </div>
    </div>
    <div class="hero-scroll">
        <span>Scroll</span>
        <div class="hero-scroll-line"></div>
    </div>
</header>

<!-- ═══════════════ FEATURES ═══════════════ -->
<section class="section" id="features">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-eyebrow">Why Nerva</span>
            <h2 class="section-title">Features you'll love</h2>
        </div>
        <div class="feature-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/></svg>
                </div>
                <h3>New PoW Algorithm</h3>
                <p>Cryptonight Adaptive v5 — every hash relies on randomly selected blockchain data, improving resistance to ASIC, FPGA, and NiceHash attacks.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3>Fast Transactions</h3>
                <p>One-minute block time means your funds arrive quickly. Fast transactions, combined with low fees, for cost-effective transfers.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L4 7v10l8 5 8-5V7l-8-5z"/><path d="M12 22V12M4 7l8 5 8-5"/></svg>
                </div>
                <h3>No ICO, No Premine</h3>
                <p>A fair launch for those who believe in a brighter future for crypto. No crowdsale, no premine — just a level playing field from block one.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Truly Private</h3>
                <p>Based on Monero's privacy technology. Untraceable and unlinkable, with users and transfer amounts hidden from the public ledger.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                </div>
                <h3>Energy Efficient</h3>
                <p>No GPU rigs or specialized hardware needed. Mine coins on your current desktop computer with no additional software.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Fair Distribution</h3>
                <p>An emphasis on CPU mining and solo mining means anyone can get involved quickly and easily. Every miner is treated equally.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ MISSION ═══════════════ -->
<section class="section section-alt" id="mission">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-eyebrow">Our Vision</span>
            <h2 class="section-title">Our Mission</h2>
        </div>
        <div class="mission-grid">
            <div class="mission-content">
                <div class="mission-item reveal">
                    <div class="mission-num">01</div>
                    <div class="mission-body">
                        <h3>Crypto for everyone</h3>
                        <p>Crypto should be for everyone, not just those who can afford the hardware to mine it. NERVA allows you to mine on standard desktop computers, without elaborate hardware or software configurations. Because if crypto is going to be our future, we all need to be able to be a part of it.</p>
                        <details class="mission-more">
                            <summary>Read more</summary>
                            <p>We are following up on this mission. We are actively working every day to produce software that is easy to use for everyone. We have APIs in .NET and PHP to allow other developers to integrate NERVA into their web and software projects. We also decided to start work on our own GUI to build these ideals of simplicity and ease of use into a lean, tidy cross platform package.</p>
                            <p>NERVA also enjoys a substantial following on Discord, Telegram and Reddit. Community is a big part of NERVA. This is truly a community focused and driven coin. The NERVA community all share a common ideal — to take crypto back from big corporations and give it back to the people, the way it was intended.</p>
                        </details>
                    </div>
                </div>
                <div class="mission-item reveal">
                    <div class="mission-num">02</div>
                    <div class="mission-body">
                        <h3>On the cutting edge</h3>
                        <p>NERVA is widely known as an experimental coin. With a custom Proof of Work algorithm, the focus on solo CPU mining and the accelerated emission curve, NERVA is changing the way people think about cryptocurrencies and how they are mined and traded.</p>
                        <details class="mission-more">
                            <summary>Read more</summary>
                            <p>NERVA was the first coin to demonstrate a self-adjusting algorithm by changing some parameters every block. Now Cryptonight Adaptive is in v5 and every single hash relies on different, randomly selected data from the blockchain. This reliance on blockchain data improves resistance to ASIC and FPGA attack.</p>
                            <p>The rapid coin emission, with all coins due to be emitted within 3 years of the genesis block, makes NERVA a project the world will be watching. NERVA defies the conventional wisdom of crypto and challenges people to think differently about how cryptocurrency is mined, traded, and how blockchains are secured.</p>
                        </details>
                    </div>
                </div>
                <div class="mission-item reveal">
                    <div class="mission-num">03</div>
                    <div class="mission-body">
                        <h3>A simple use case</h3>
                        <p>To provide a stable blockchain with fast, low fee transfers usable by anyone with a straightforward, no nonsense interface. To provide tools and resources to assist developers in integrating NERVA as an alternate payment method.</p>
                        <details class="mission-more">
                            <summary>Read more</summary>
                            <p>Our WooCommerce plugin allows you to accept NERVA on your ecommerce site. Our APIs allow you to integrate NERVA into your next project. Maybe you'd like to make an online game and use NERVA as an in-game currency. The possibilities are endless.</p>
                            <p>We have very active development on multiple fronts, creating more ways for you to trade and use NERVA. We are actively seeking additional exchanges and working on bringing you great ways to spend the coins you mine and buy.</p>
                        </details>
                    </div>
                </div>
            </div>
            <div class="mission-visual reveal">
                <div class="blockchain-viz">
                    <div class="bc-block bc-block-1">
                        <span class="bc-hash">0x4a2f...</span>
                        <span class="bc-height">#94521</span>
                    </div>
                    <div class="bc-connector"></div>
                    <div class="bc-block bc-block-2">
                        <span class="bc-hash">0x8b1c...</span>
                        <span class="bc-height">#94522</span>
                    </div>
                    <div class="bc-connector"></div>
                    <div class="bc-block bc-block-3 active">
                        <span class="bc-hash">0xf3d9...</span>
                        <span class="bc-height">#94523</span>
                        <span class="bc-pulse"></span>
                    </div>
                </div>
                <div class="mission-visual-label">
                    <span class="pulse"></span>
                    <span>Decentralized Network</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ SATOSHI ═══════════════ -->
<section class="section section-satoshi" id="satoshi">
    <div class="container">
        <div class="satoshi-content reveal">
            <div class="satoshi-quote">
                <svg class="satoshi-quote-mark" width="60" height="60" viewBox="0 0 24 24" fill="currentColor"><path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.991-2.722c3.207-1.017 6.033-3.291 6.033-5.939h-5.042v-9.339h8.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.991-2.722c3.207-1.017 6.033-3.291 6.033-5.939h-5.042v-9.339h8.983z"/></svg>
                <p>According to Satoshi's whitepaper, Bitcoin was supposed to be mined by CPUs. NERVA is trying to stay true to that vision by being pool resistant.</p>
                <span class="satoshi-attr">— Satoshi Nakamoto's Whitepaper: "One-CPU-one-vote"</span>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ NODE MAP ═══════════════ -->
<section class="section section-alt" id="nodemap">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-eyebrow">Global Network</span>
            <h2 class="section-title">Node Map</h2>
            <p class="section-desc">NERVA is decentralized due to its pool resistance and CPU-only mining. Each miner operates a full node, making it extremely resistant to 51% attacks.</p>
        </div>
        <div class="nodemap-wrapper reveal">
            <iframe src="https://map.nerva.one/nodemap.html" width="100%" height="600" style="border:none;border-radius:16px;" allowfullscreen="" loading="lazy" title="Nerva Node Map"></iframe>
        </div>
    </div>
</section>

<!-- ═══════════════ ROADMAP ═══════════════ -->
<section class="section" id="roadmap">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-eyebrow">What's Next</span>
            <h2 class="section-title">Roadmap</h2>
        </div>
        <div class="roadmap">
            <div class="roadmap-group reveal">
                <h3 class="roadmap-year">2021</h3>
            </div>
            <div class="roadmap-item reveal">
                <div class="roadmap-dot"></div>
                <div class="roadmap-content">
                    <span class="roadmap-date">Q4 2021</span>
                    <h4>XNV Treasury Buybacks</h4>
                    <p>Continue the XNV Treasury buyback via TradeOgre. 100,100 coins currently in the Treasury Wallet.</p>
                </div>
            </div>
            <div class="roadmap-item reveal">
                <div class="roadmap-dot"></div>
                <div class="roadmap-content">
                    <span class="roadmap-date">Q4 2021</span>
                    <h4>Bitbucket to GitHub Migration</h4>
                    <p>Migrate the Nerva Bitbucket repository to GitHub, making it accessible to more developers.</p>
                </div>
            </div>
            <div class="roadmap-item reveal">
                <div class="roadmap-dot"></div>
                <div class="roadmap-content">
                    <span class="roadmap-date">Q4 2021</span>
                    <h4>Rebrand to New Domain</h4>
                    <p>Set up Nerva services on nerva.one domain, release new version of Nerva software and update outside links.</p>
                </div>
            </div>
            <div class="roadmap-group reveal">
                <h3 class="roadmap-year">2022</h3>
            </div>
            <div class="roadmap-item reveal">
                <div class="roadmap-dot"></div>
                <div class="roadmap-content">
                    <span class="roadmap-date">Q1 2022</span>
                    <h4>Mobile Wallet (Android & iOS)</h4>
                    <p>Provide a Nerva Mobile Wallet (NMW) to facilitate transactions and provide secure storage on mobile devices.</p>
                </div>
            </div>
            <div class="roadmap-group reveal">
                <h3 class="roadmap-year roadmap-future">Future</h3>
            </div>
            <div class="roadmap-item reveal">
                <div class="roadmap-dot roadmap-dot-future"></div>
                <div class="roadmap-content">
                    <span class="roadmap-date">TBD</span>
                    <h4>DEX Integration</h4>
                    <p>Buy and sell XNV as a wrapped ERC-20 token via a decentralized exchange without KYC.</p>
                </div>
            </div>
            <div class="roadmap-item reveal">
                <div class="roadmap-dot roadmap-dot-future"></div>
                <div class="roadmap-content">
                    <span class="roadmap-date">TBD</span>
                    <h4>1-Click CPU Miner</h4>
                    <p>A one-click solo miner to spread full nodes even more and make mining accessible to new users.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ EXCHANGES ═══════════════ -->
<section class="section section-alt" id="exchanges">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-eyebrow">Get XNV</span>
            <h2 class="section-title">Where to Trade</h2>
        </div>
        <div class="exchange-grid">
            <div class="exchange-card reveal">
                <div class="exchange-logo">
                    <img src="images/tradeogre-logo.png" alt="TradeOgre" height="48" loading="lazy">
                </div>
                <h3>TradeOgre</h3>
                <p>Shrek loves crypto too! BTC pairs for trading NERVA.</p>
                <a href="https://tradeogre.com/exchange/BTC-XNV" target="_blank" rel="nofollow noopener" class="btn btn-primary btn-sm">
                    Trade on TradeOgre
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M7 7h10v10"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ DOWNLOADS ═══════════════ -->
<section class="section" id="downloads">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-eyebrow">Get Started</span>
            <h2 class="section-title">Downloads</h2>
            <p class="section-desc">
                CLI Version <?php echo CLI_VERSION; ?>: <?php echo CLI_CODENAME; ?> ·
                GUI Version <?php echo GUI_VERSION; ?>: <?php echo GUI_CODENAME; ?>
            </p>
        </div>
        <div class="download-grid">
            <div class="download-card reveal">
                <div class="download-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/></svg>
                </div>
                <h3>Linux</h3>
                <p>Apps for Linux x64</p>
                <div class="download-buttons">
                    <a href="<?php echo LINUX_GUI_LINK; ?>" class="btn btn-primary btn-block btn-sm">Desktop App (GUI)</a>
                    <a href="<?php echo LINUX_CLI_LINK; ?>" class="btn btn-ghost btn-block btn-sm">Command Line (CLI)</a>
                </div>
            </div>
            <div class="download-card reveal">
                <div class="download-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 12h18M12 3v18"/></svg>
                </div>
                <h3>Windows</h3>
                <p>Apps for Windows x64</p>
                <div class="download-buttons">
                    <a href="<?php echo WINDOWS_GUI_LINK; ?>" class="btn btn-primary btn-block btn-sm">Desktop App (GUI)</a>
                    <a href="<?php echo WINDOWS_CLI_LINK; ?>" class="btn btn-ghost btn-block btn-sm">Command Line (CLI)</a>
                </div>
            </div>
            <div class="download-card reveal">
                <div class="download-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a4 4 0 0 0-4 4H7a4 4 0 0 0-4 4v3a4 4 0 0 0 4 4h0a4 4 0 0 0 4 4v0a4 4 0 0 0 4 4h3a4 4 0 0 0 4-4V2z"/></svg>
                </div>
                <h3>macOS</h3>
                <p>Apps for Mac OS</p>
                <div class="download-buttons">
                    <a href="<?php echo MAC_GUI_LINK; ?>" class="btn btn-primary btn-block btn-sm">Desktop App (GUI)</a>
                    <a href="<?php echo MAC_CLI_LINK; ?>" class="btn btn-ghost btn-block btn-sm">Command Line (CLI)</a>
                </div>
            </div>
            <div class="download-card reveal">
                <div class="download-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h.01M10 10h.01"/></svg>
                </div>
                <h3>Ledger Nano S</h3>
                <p>Requires Nerva <?php echo LEDGER_VERSION; ?> + Python</p>
                <div class="download-buttons">
                    <a href="<?php echo LEDGER_LINK; ?>" class="btn btn-primary btn-block btn-sm">All Platforms</a>
                </div>
            </div>
            <div class="download-card reveal">
                <div class="download-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.5 3.5 0 0 0-.94-2.61c3.12-.85 6-3 6-6.34 0-2.49-1.41-4.67-3.5-5.84A3.5 3.5 0 0 0 14.5 2H9.5a3.5 3.5 0 0 0-3 1.39A7 7 0 0 0 3 9.5c0 3.34 2.88 5.49 6 6.34"/></svg>
                </div>
                <h3>Source Code</h3>
                <p>Nerva project repositories</p>
                <div class="download-buttons">
                    <a href="https://github.com/nerva-project" target="_blank" rel="noopener" class="btn btn-primary btn-block btn-sm">View on GitHub</a>
                </div>
            </div>
            <div class="download-card reveal">
                <div class="download-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8v13H3V8M1 3h22v5H1zM10 12h4"/></svg>
                </div>
                <h3>QuickSync</h3>
                <p>Fast blockchain sync</p>
                <div class="download-buttons">
                    <a href="<?php echo QUICKSYNC_LINK; ?>" class="btn btn-primary btn-block btn-sm">Download QuickSync</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ PAPER WALLET ═══════════════ -->
<section class="section section-alt" id="paper-wallet">
    <div class="container">
        <div class="pw-grid">
            <div class="pw-content reveal">
                <span class="section-eyebrow">Cold Storage</span>
                <h2 class="section-title">Paper Wallet</h2>
                <p>Just looking to buy some NERVA and need a place to stash it? Generate a paper wallet for secure offline storage.</p>
                <button class="btn btn-primary" id="generate_paper_wallet">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    Generate Paper Wallet
                </button>
                <div id="paperwallet_result" class="pw-result"></div>
            </div>
            <div class="pw-visual reveal">
                <div class="pw-card">
                    <div class="pw-card-header">
                        <span class="pw-card-brand">NERVA</span>
                        <span class="pw-card-qr"></span>
                    </div>
                    <div class="pw-card-addr">Nerva Address Placeholder</div>
                    <div class="pw-card-footer">
                        <span>View Key</span>
                        <span>Spend Key</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ MINING ═══════════════ -->
<section class="section" id="mining">
    <div class="container">
        <div class="pw-grid">
            <div class="pw-content reveal">
                <span class="section-eyebrow">Start Earning</span>
                <h2 class="section-title">Start Mining</h2>
                <p>NERVA is super easy to mine. No extra software, no pools to look up. Just download the software and go — solo mine directly from your CPU.</p>
                <div class="mining-buttons">
                    <a href="<?php echo MINING_GUI_LINK; ?>" class="btn btn-primary btn-block">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                        GUI Mining Tutorial <small style="display:block;opacity:.7;font-size:11px;">For new users</small>
                    </a>
                    <a href="<?php echo MINING_CLI_LINK; ?>" class="btn btn-ghost btn-block">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 17l8-8 8 8M12 9v8"/></svg>
                        CLI Mining Tutorial <small style="display:block;opacity:.7;font-size:11px;">For advanced users</small>
                    </a>
                </div>
                <div class="mining-calc">
                    <h3>Mining Calculator</h3>
                    <a href="https://www.cryptunit.com/coin/XNV?hr=1000" target="_blank" rel="nofollow noopener" class="link-arrow">
                        NERVA Mining Calculator on CryptUnit →
                    </a>
                </div>
            </div>
            <div class="pw-visual reveal">
                <div class="mining-viz">
                    <div class="mv-pickaxe">
                        <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M14 6l7-7M10 6L3-1M14 6h-4M10 6h4M10 6l-3 3M14 6l3 3M7 9l-4 4M17 9l4 4M7 9v6M17 9v6"/>
                        </svg>
                    </div>
                    <div class="mv-coin">
                        <span>XNV</span>
                    </div>
                    <div class="mv-label">1 CPU = 1 VOTE</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ SOCIAL ═══════════════ -->
<section class="section section-alt" id="social">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-eyebrow">Stay Connected</span>
            <h2 class="section-title">Join the Community</h2>
        </div>
        <div class="social-grid reveal">
            <a href="https://discord.gg/ufysfvcFwe" target="_blank" rel="noopener" class="social-card social-discord">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><path d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.74 19.74 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 0 0-.041-.106 13.1 13.1 0 0 1-1.872-.892.077.077 0 0 1-.008-.128c.126-.094.252-.192.372-.291a.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.009c.12.099.246.198.373.292a.077.077 0 0 1-.006.127c-.598.349-1.22.645-1.873.891a.076.076 0 0 0-.04.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.84 19.84 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.06.06 0 0 0-.031-.028zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                <span class="social-name">Discord</span>
                <span class="social-desc">Most active channel + Support</span>
            </a>
            <a href="https://twitter.com/NervaCurrency" target="_blank" rel="noopener" class="social-card">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.91l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                <span class="social-name">Twitter / X</span>
                <span class="social-desc">Follow for updates</span>
            </a>
            <a href="https://www.reddit.com/r/Nerva/" target="_blank" rel="noopener" class="social-card">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 0 1-2.498.056l-2.597-.547-.801 3.837c1.624.07 3.062.512 4.236 1.305.288-.299.69-.485 1.14-.485a1.563 1.563 0 1 1-1.562 1.563c0 .048.007.095.012.142-1.195-.851-2.805-1.36-4.572-1.36-1.762 0-3.368.506-4.562 1.354.008-.053.015-.106.015-.16a1.563 1.563 0 1 1-1.563-1.563c.468 0 .877.212 1.154.541 1.207-.838 2.688-1.335 4.305-1.405l.967-4.375a.28.28 0 0 1 .323-.213l2.805.59a1.25 1.25 0 0 1 1.174-.825zm-3.703 5.395c-3.038 0-5.496 1.948-5.496 4.348 0 2.4 2.458 4.349 5.496 4.349 3.037 0 5.495-1.949 5.495-4.349 0-2.4-2.458-4.348-5.495-4.348zm-2.598 4.018a.95.95 0 0 1 .95.949.95.95 0 0 1-.95.948.95.95 0 0 1-.95-.948.95.95 0 0 1 .95-.949zm5.196 0a.95.95 0 0 1 .95.949.95.95 0 0 1-.95.948.95.95 0 0 1-.95-.948.95.95 0 0 1 .95-.949z"/></svg>
                <span class="social-name">Reddit</span>
                <span class="social-desc">Join the discussion</span>
            </a>
            <a href="https://t.me/NervaXNV" target="_blank" rel="noopener" class="social-card">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.781-.418-1.214.418-1.917.243-.222 4.495-4.118 4.6-4.463.011-.04.014-.19-.072-.27-.086-.079-.213-.052-.213-.052s-5.42 3.485-6.216 3.93c-.788.442-1.615.478-2.31.016-.599-.397-.562-.9-.337-1.593.18-.554 1.076-4.49 1.287-5.438.116-.523.265-.724.526-.725.264 0 .555.265.555.265z"/></svg>
                <span class="social-name">Telegram</span>
                <span class="social-desc">Quick chat & news</span>
            </a>
            <a href="https://github.com/nerva-project" target="_blank" rel="noopener" class="social-card">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                <span class="social-name">GitHub</span>
                <span class="social-desc">Source code & issues</span>
            </a>
        </div>
    </div>
</section>

<!-- ═══════════════ FAQ ═══════════════ -->
<section class="section" id="faq">
    <div class="container container-sm">
        <div class="section-head reveal">
            <span class="section-eyebrow">Questions</span>
            <h2 class="section-title">FAQ</h2>
        </div>
        <div class="faq-list reveal">
            <details class="faq-item">
                <summary>Where can I find the documentation for Nerva?</summary>
                <div class="faq-answer"><p>Please refer to the <a href="https://docs.nerva.one/" target="_blank" rel="noopener">Nerva Wiki</a>.</p></div>
            </details>
            <details class="faq-item">
                <summary>How can I check the balance of a paper wallet?</summary>
                <div class="faq-answer"><p>To check a paper wallet's balance you have to restore the wallet: <a href="https://docs.nerva.one/guides/cli/#restoring-a-wallet" target="_blank" rel="noopener">Restoring a wallet</a>. There is no way to check a balance offline because Nerva is a privacy coin.</p></div>
            </details>
            <details class="faq-item">
                <summary>How can I calculate my mining rewards?</summary>
                <div class="faq-answer"><p>Use the <a href="https://www.cryptunit.com/coin/XNV" target="_blank" rel="nofollow noopener">Mining Calculator from CryptUnit</a>.</p></div>
            </details>
            <details class="faq-item">
                <summary>Are there any video tutorials to start mining?</summary>
                <div class="faq-answer"><p>Yes, check out the <a href="https://www.youtube.com/channel/UC84v_i1iNZrLUUA9XbhuCAQ/playlists" target="_blank" rel="noopener">Nerva YouTube channel</a>.</p></div>
            </details>
            <details class="faq-item">
                <summary>Is there any other chart for Nerva (XNV)?</summary>
                <div class="faq-answer"><p>Yes, check out the <a href="https://charts.cointrader.pro/charts.html?coin=NERVA%3ABTC" target="_blank" rel="noopener">Nerva Coin Chart on Cointrader</a>.</p></div>
            </details>
            <details class="faq-item">
                <summary>What's the max supply of Nerva?</summary>
                <div class="faq-answer"><p>There will be around 18.5 million coins issued before "tail emission" occurs, which is a small ~1% annual inflation to keep miners incentivized, replace lost coins, and provide future liquidity.</p></div>
            </details>
            <details class="faq-item">
                <summary>Where on my machine is the Nerva blockchain stored?</summary>
                <div class="faq-answer"><p>Windows: <code>C:\ProgramData\nerva</code><br>Linux: <code>~/.nerva</code></p></div>
            </details>
            <details class="faq-item">
                <summary>My question is not covered here — what should I do?</summary>
                <div class="faq-answer"><p>Please join our <a href="https://discord.gg/ufysfvcFwe" target="_blank" rel="noopener">active Discord server</a> and ask for help.</p></div>
            </details>
        </div>
    </div>
</section>

<!-- ═══════════════ FOOTER ═══════════════ -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <span class="footer-logo">NERVA</span>
                <p>Advanced ideas. Simple hardware. A private, CPU-mineable cryptocurrency staying true to Satoshi's vision.</p>
            </div>
            <div class="footer-links">
                <a href="#features">Features</a>
                <a href="#downloads">Downloads</a>
                <a href="#mining">Mining</a>
                <a href="https://docs.nerva.one" target="_blank" rel="noopener">Wiki</a>
                <a href="https://explorer.nerva.one" target="_blank" rel="noopener">Explorer</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Copyright © 2018–<?php echo date('Y'); ?> NERVA Project. All rights reserved.</p>
            <p>1 CPU = 1 Vote</p>
        </div>
    </div>
</footer>

<script src="js/script.js?v=<?php echo time(); ?>"></script>
<script>
document.getElementById('generate_paper_wallet').addEventListener('click', function() {
    var result = document.getElementById('paperwallet_result');
    result.innerHTML = '';
    result.style.display = 'block';

    var seed = cnUtil.sc_reduce32(cnUtil.rand_32());
    var keys = cnUtil.create_address(seed);
    var mnemonic = mn_encode(seed, "english");

    var html = '<div class="pw-result-box">' +
        '<div class="pw-result-row"><strong>Address</strong><br><code class="breakable">' + cnUtil.pubkeys_to_string(keys.spend.pub, keys.view.pub) + '</code></div>' +
        '<div class="pw-result-row"><strong>Mnemonic Seed</strong><br><code class="breakable">' + mnemonic + '</code></div>' +
        '<div class="pw-result-row"><strong>View Keys</strong><br>Public: <code class="breakable">' + keys.view.pub + '</code><br>Secret: <code class="breakable">' + keys.view.sec + '</code></div>' +
        '<div class="pw-result-row"><strong>Spend Keys</strong><br>Public: <code class="breakable">' + keys.spend.pub + '</code><br>Secret: <code class="breakable">' + keys.spend.sec + '</code></div>' +
        '<div class="pw-result-warn">⚠ Please verify the paper wallet before transferring funds. Funds cannot be recovered if the paper wallet is incorrect.</div>' +
        '</div>';
    result.innerHTML = html;
});
</script>
</body>
</html>
