<?php
require_once __DIR__ . '/auth.php';
adventureworks_require_login();
include 'layout.php';
?>

<div class="main-inner">
    <section class="page-hero">
        <div>
            <p class="eyebrow">Executive Overview</p>
            <h2>Operational reporting in one workspace</h2>
            <p class="page-copy">A single view for product performance, revenue activity, and customer coverage so decision-makers can move from summary to detail without switching systems.</p>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong>1</strong>
                <label>Warehouse source</label>
            </div>
            <div class="hero-stat">
                <strong>3</strong>
                <label>Business domains</label>
            </div>
        </div>
    </section>

    <section class="metrics-grid">
        <article class="metric-card">
            <h3>Product operations</h3>
            <strong>Catalog health</strong>
            <span>Track assortment size, pricing depth, and premium inventory visibility.</span>
        </article>
        <article class="metric-card warm">
            <h3>Revenue tracking</h3>
            <strong>Sales performance</strong>
            <span>Review revenue flow, monthly movement, and highest-value transactions.</span>
        </article>
        <article class="metric-card success">
            <h3>Customer insight</h3>
            <strong>Audience quality</strong>
            <span>Measure coverage, contactability, and value distribution across profiles.</span>
        </article>
        <article class="metric-card danger">
            <h3>Platform status</h3>
            <strong>Reporting ready</strong>
            <span>Consistent components, mobile-friendly layout, and a clean corporate tone.</span>
        </article>
    </section>

    <section class="welcome-grid">
        <section>
            <div class="panel-header">
                <div>
                    <h3>Workspace entry points</h3>
                    <p>Move directly into the area you need, with the business summary already aligned to the page context.</p>
                </div>
            </div>
            <div class="quick-links">
                <a class="quick-link" href="products.php">
                    <strong>Products intelligence</strong>
                    <span>Review catalog health, pricing range, and product-level visibility.</span>
                </a>
                <a class="quick-link" href="sales.php">
                    <strong>Revenue intelligence</strong>
                    <span>See monthly performance, top revenue contributors, and transaction scale.</span>
                </a>
                <a class="quick-link" href="customers.php">
                    <strong>Customer intelligence</strong>
                    <span>Understand audience quality, profile coverage, and value segmentation.</span>
                </a>
            </div>
        </section>

        <section>
            <div class="panel-header">
                <div>
                    <h3>Corporate standards</h3>
                    <p>The visual system is tuned to feel like a lightweight internal portal, not a classroom prototype.</p>
                </div>
            </div>
            <div class="list-panel">
                <div class="list-item">
                    <div>
                        <strong>Information hierarchy</strong>
                        <span>Summary first, then operational KPIs, then table detail.</span>
                    </div>
                    <em>Clear</em>
                </div>
                <div class="list-item">
                    <div>
                        <strong>Consistent components</strong>
                        <span>Shared cards, badges, search, and data tables across all reports.</span>
                    </div>
                    <em>Unified</em>
                </div>
                <div class="list-item">
                    <div>
                        <strong>Responsive layout</strong>
                        <span>Desktop-first dashboard flow that still works cleanly on smaller screens.</span>
                    </div>
                    <em>Ready</em>
                </div>
            </div>
        </section>
    </section>

    <footer class="workspace-footer">
        <div>
            <strong>AdventureWorks Analytics Portal</strong>
            <span>Internal reporting workspace for business review and decision support.</span>
        </div>
        <div>
            <span>Support: BI Operations Team</span>
            <span>Data source: AdventureWorksDW2012</span>
        </div>
    </footer>
</div>

</main></div></body></html>
