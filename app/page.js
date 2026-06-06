import WorkspaceShell from '../components/WorkspaceShell';

export default function HomePage() {
  return (
    <WorkspaceShell currentPage="/">
      <div className="main-inner">
        <section className="page-hero">
          <div>
            <p className="eyebrow">Executive Overview</p>
            <h2>Operational reporting in one workspace</h2>
            <p className="page-copy">
              A single view for product performance, revenue activity, and customer coverage so decision-makers can move from summary to detail without switching systems.
            </p>
          </div>
          <div className="hero-stats">
            <div className="hero-stat">
              <strong>1</strong>
              <label>Warehouse source</label>
            </div>
            <div className="hero-stat">
              <strong>3</strong>
              <label>Business domains</label>
            </div>
          </div>
        </section>

        <section className="metrics-grid">
          <article className="metric-card">
            <h3>Product operations</h3>
            <strong>Catalog health</strong>
            <span>Track assortment size, pricing depth, and premium inventory visibility.</span>
          </article>
          <article className="metric-card warm">
            <h3>Revenue tracking</h3>
            <strong>Sales performance</strong>
            <span>Review revenue flow, monthly movement, and highest-value transactions.</span>
          </article>
          <article className="metric-card success">
            <h3>Customer insight</h3>
            <strong>Audience quality</strong>
            <span>Measure coverage, contactability, and value distribution across profiles.</span>
          </article>
          <article className="metric-card danger">
            <h3>Platform status</h3>
            <strong>Reporting ready</strong>
            <span>Consistent components, mobile-friendly layout, and a clean corporate tone.</span>
          </article>
        </section>

        <section className="welcome-grid">
          <section>
            <div className="panel-header">
              <div>
                <h3>Workspace entry points</h3>
                <p>Move directly into the area you need, with the business summary already aligned to the page context.</p>
              </div>
            </div>
            <div className="quick-links">
              <a className="quick-link" href="/products">
                <strong>Products intelligence</strong>
                <span>Review catalog health, pricing range, and product-level visibility.</span>
              </a>
              <a className="quick-link" href="/sales">
                <strong>Revenue intelligence</strong>
                <span>See monthly performance, top revenue contributors, and transaction scale.</span>
              </a>
              <a className="quick-link" href="/customers">
                <strong>Customer intelligence</strong>
                <span>Understand audience quality, profile coverage, and value segmentation.</span>
              </a>
            </div>
          </section>

          <section>
            <div className="panel-header">
              <div>
                <h3>Corporate standards</h3>
                <p>The visual system is tuned to feel like a lightweight internal portal, not a classroom prototype.</p>
              </div>
            </div>
            <div className="list-panel">
              <div className="list-item">
                <div>
                  <strong>Information hierarchy</strong>
                  <span>Summary first, then operational KPIs, then table detail.</span>
                </div>
                <em>Clear</em>
              </div>
              <div className="list-item">
                <div>
                  <strong>Consistent components</strong>
                  <span>Shared cards, badges, search, and data tables across all reports.</span>
                </div>
                <em>Unified</em>
              </div>
              <div className="list-item">
                <div>
                  <strong>Responsive layout</strong>
                  <span>Desktop-first dashboard flow that still works cleanly on smaller screens.</span>
                </div>
                <em>Ready</em>
              </div>
            </div>
          </section>
        </section>

        <footer className="workspace-footer">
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
    </WorkspaceShell>
  );
}
