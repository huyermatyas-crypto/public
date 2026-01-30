<?php get_header(); ?>

<div class="hero">
    <div class="hero-content">
        <h1><?php bloginfo('name'); ?></h1>
        <p><?php bloginfo('description'); ?></p>
        
        <div class="hero-locations">
            <div class="location-card">
                <div class="location-card-icon">📍</div>
                <h3>Teplice</h3>
                <p>Rokycanova 896/1<br>415 01 Teplice</p>
            </div>
            <div class="location-card">
                <div class="location-card-icon">📍</div>
                <h3>Most</h3>
                <p>Lidická 63/21<br>434 01 Most</p>
            </div>
        </div>
        
        <div class="hero-cta">
            <a href="#vyhody" class="cta-button">Objednat službu</a>
        </div>
    </div>
</div>

<div class="container">
    <!-- Proč mít virtuální sídlo -->
    <section id="vyhody">
        <h2>Proč si vybrat OfficeMT</h2>
        <div class="features">
            <div class="feature-item">
                <h3>📍 Oficiální sídlo</h3>
                <p>Designované sídlo vaší společnosti v souladu se zákonem o živnostenském podnikání a požadavky obchodního rejstříku.</p>
            </div>
            <div class="feature-item">
                <h3>💰 Úspora nákladů</h3>
                <p>Jen zlomek ceny oproti vlastní kanceláři. Žádné nájmy, energie ani personální náklady.</p>
            </div>
            <div class="feature-item">
                <h3>📬 Správa pošty</h3>
                <p>Denní přebírání, e-mailová upozornění, bezpečná úschova a přeposílání korespondence.</p>
            </div>
            <div class="feature-item">
                <h3>🔒 Ochrana soukromí</h3>
                <p>Zveřejňujte profesionální adresu místo svého bydliště vedení společnosti.</p>
            </div>
            <div class="feature-item">
                <h3>⚡ Rychlé zřízení</h3>
                <p>Online registrace bez papírování. Změny provádíte jednoduše a bez zbytečné administrativy.</p>
            </div>
            <div class="feature-item">
                <h3>✅ Stabilní zázemí</h3>
                <p>Služby v nemovitosti v našem vlastnictví. Spolehlivý partner pro dlouhodobou spolupráci.</p>
            </div>
        </div>
    </section>

    <!-- Ceník -->
    <section id="cenik">
        <h2>Flexibilní ceník na míru vaší firmě</h2>
        
        <div class="pricing-grid">
            <!-- Program GOLD -->
            <div class="pricing-card">
                <h3>GOLD</h3>
                <p>Základní varianta<br>pro menší a střední firmy</p>
                
                <div class="pricing-card-content">
                    <strong>Služby v ceně:</strong>
                    <ul>
                        <li>✓ Poskytnutí sídla společnosti</li>
                        <li>✓ Korespondenční adresa</li>
                        <li>✓ Příjem pošty včetně doporučených zásilek</li>
                        <li>✓ 1× týdně e-mailové upozornění (scan obálek)</li>
                        <li>✓ Úschova pošty k osobnímu vyzvednutí</li>
                        <li>✓ Přeposlání listovních zásilek 1× měsíčně</li>
                    </ul>
                </div>

                <strong>Ceny bez DPH:</strong>
                <div class="price-table">
                    <p><span>3 roky:</span> <strong>199 Kč/měsíc</strong></p>
                    <p><span>2 roky:</span> <strong>249 Kč/měsíc</strong></p>
                    <p><span>1 rok:</span> <strong>299 Kč/měsíc</strong></p>
                    <p><span>6 měsíců:</span> <strong>450 Kč/měsíc</strong></p>
                </div>
                <a href="#kontakt" class="cta-button cta-button-primary" style="display: block; text-align: center;">Objednat GOLD</a>
            </div>

            <!-- Program PLATINUM -->
            <div class="pricing-card">
                <h3>PLATINUM</h3>
                <p>Prémiová varianta<br>pro aktivní firmy s vyšším objemem</p>
                
                <div class="pricing-card-content">
                    <strong>Služby v ceně:</strong>
                    <ul>
                        <li>✓ Poskytnutí sídla společnosti</li>
                        <li>✓ Korespondenční adresa</li>
                        <li>✓ Příjem pošty včetně výzev doporučených zásilek</li>
                        <li>✓ 1× týdně e-mailové upozornění (scan obálek)</li>
                        <li>✓ Úschova pošty</li>
                        <li>✓ Přeposlání listovních zásilek 1× týdně (doporučená pošta)</li>
                    </ul>
                </div>

                <strong>Ceny bez DPH:</strong>
                <div class="price-table">
                    <p><span>3 roky:</span> <strong>399 Kč/měsíc</strong></p>
                    <p><span>2 roky:</span> <strong>449 Kč/měsíc</strong></p>
                    <p><span>1 rok:</span> <strong>499 Kč/měsíc</strong></p>
                    <p><span>6 měsíců:</span> <strong>650 Kč/měsíc</strong></p>
                </div>
                <a href="#kontakt" class="cta-button cta-button-primary" style="display: block; text-align: center;">Objednat PLATINUM</a>
            </div>
        </div>
    </section>

    <!-- Doplňkové služby -->
    <section id="sluzby">
        <h2>Doplňkové služby</h2>
        <div style="background-color: var(--light-bg); padding: 40px; border-radius: 8px;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; text-align: left;">
                        <strong>Vyhotovení souhlasu se sídlem nebo plné moci</strong>
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: var(--primary-color);">
                        150 Kč bez DPH / ks
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; text-align: left;">
                        <strong>Konverze dokumentu (Czech POINT)</strong>
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: var(--primary-color);">
                        60 Kč bez DPH / ks
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; text-align: left;">
                        <strong>Vyhotovení podkladů pro změnu sídla v OR</strong>
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: var(--primary-color);">
                        500 Kč bez DPH / ks
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; text-align: left;">
                        <strong>Kompletní vyřízení změny sídla v OR</strong>
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: var(--primary-color);">
                        2 000 Kč
                    </td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; text-align: left;">
                        <strong>Administrativní poplatek (chybná/duplicitní platba)</strong>
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: var(--primary-color);">
                        500 Kč bez DPH
                    </td>
                </tr>
            </table>

            <h3 style="margin-top: 40px;">Poštovné do zahraničí</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding: 15px; text-align: left;">
                        <strong>Program GOLD</strong><br>
                        <small>Maximální hmotnost: 250 g</small>
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: var(--primary-color);">
                        49 Kč bez DPH / měsíc
                    </td>
                </tr>
                <tr>
                    <td style="padding: 15px; text-align: left;">
                        <strong>Program PLATINUM</strong><br>
                        <small>Maximální hmotnost: 250 g</small>
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; color: var(--primary-color);">
                        349 Kč bez DPH / měsíc
                    </td>
                </tr>
            </table>
        </div>
    </section>

    <!-- Kontakt -->
    <section id="kontakt">
        <div class="contact-info">
            <h2>Kontaktujte nás</h2>
            <p>Máte otázky? Rádi vám pomůžeme s výběrem vhodného řešení.</p>
            <div class="contact-details">
                <div class="contact-item">
                    <strong>Email</strong>
                    <p><a href="mailto:posta@officemt.cz" style="color: var(--primary-color);">posta@officemt.cz</a></p>
                </div>
                <div class="contact-item">
                    <strong>Web</strong>
                    <p><a href="https://www.officemt.cz" style="color: var(--primary-color);" target="_blank">www.officemt.cz</a></p>
                </div>
                <div class="contact-item">
                    <strong>Adresa</strong>
                    <p>Rokycanova 896/1<br>415 01 Teplice</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
