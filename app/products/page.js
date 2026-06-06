import WorkspaceShell from '../../components/WorkspaceShell';
import { exportLinkFor, getProductReport } from '../../lib/report-data';

export default function ProductsPage({ searchParams }) {
  const report = getProductReport(searchParams);
  const productExportLink = exportLinkFor('products', {
    search: report.search,
    min_price: report.minPrice,
    max_price: report.maxPrice,
    sort: report.sort,
  });

  return (
    <WorkspaceShell currentPage="products">
      <div className="main-inner">
        <section className="page-hero">
          <div>
            <p className="eyebrow">Product Intelligence</p>
            <h2>Catalog performance at a glance</h2>
            <p className="page-copy">Track assortment size, pricing depth, and premium inventory in a layout that feels closer to a real BI dashboard than a basic report table.</p>
          </div>
          <div className="hero-stats">
            <div className="hero-stat">
              <strong>{report.totalProducts.toLocaleString()}</strong>
              <label>Total SKUs</label>
            </div>
            <div className="hero-stat">
              <strong>{report.filteredProducts.toLocaleString()}</strong>
              <label>Matching products</label>
            </div>
          </div>
        </section>

        <section className="metrics-grid">
          <article className="metric-card">
            <h3>Total products</h3>
            <strong>{report.totalProducts.toLocaleString()}</strong>
            <span>Visible inventory records in the product dimension.</span>
          </article>
          <article className="metric-card warm">
            <h3>Average list price</h3>
            <strong>₱{report.avgPrice.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong>
            <span>A quick pulse check on catalog pricing level.</span>
          </article>
          <article className="metric-card success">
            <h3>Color-coded products</h3>
            <strong>{report.coloredProducts.toLocaleString()}</strong>
            <span>Products carrying a visible color attribute.</span>
          </article>
          <article className="metric-card danger">
            <h3>Premium range</h3>
            <strong>{report.premiumProducts.toLocaleString()}</strong>
            <span>Items priced at 1,000 and above.</span>
          </article>
        </section>

        <section className="panel table-panel">
          <div className="toolbar report-toolbar">
            <div>
              <div className="panel-header">
                <div>
                  <h3>Product catalog explorer</h3>
                  <p>Browse the most valuable products first and filter by name when you need a faster lookup.</p>
                </div>
              </div>
              <p className="results-note">{report.filteredProducts.toLocaleString()} matching products {report.filtersActive ? 'after filters.' : 'in the catalog.'}</p>
            </div>
            <div className="toolbar-actions">
              <a className="export-link" href={productExportLink}>Download CSV</a>
              <a className="export-link subtle" href="/products">Reset</a>
            </div>
          </div>

          <form method="GET" className="filter-bar">
            <label className="filter-field">
              <span>Search</span>
              <input className="search" name="search" placeholder="Search product, bike, helmet..." defaultValue={report.search} />
            </label>
            <label className="filter-field">
              <span>Min price</span>
              <input className="search" type="number" name="min_price" min="0" step="0.01" defaultValue={report.minPrice ?? ''} />
            </label>
            <label className="filter-field">
              <span>Max price</span>
              <input className="search" type="number" name="max_price" min="0" step="0.01" defaultValue={report.maxPrice ?? ''} />
            </label>
            <label className="filter-field">
              <span>Sort by</span>
              <select className="search" name="sort" defaultValue={report.sort}>
                <option value="price_desc">Highest price</option>
                <option value="price_asc">Lowest price</option>
                <option value="name_asc">Product name</option>
              </select>
            </label>
            <div className="filter-actions">
              <button className="btn" type="submit">Apply filters</button>
            </div>
          </form>

          <p className="table-caption">Showing up to 50 products, sorted to keep the selected priority at the top.</p>

          <table>
            <thead>
              <tr>
                <th>Product</th>
                <th>Color</th>
                <th>Price</th>
                <th>Status</th>
                <th>Mode</th>
              </tr>
            </thead>
            <tbody>
              {report.rows.length ? (
                report.rows.map((row) => {
                  const statusClass = row.price >= 1000 ? 'warn' : 'soft';
                  const statusLabel = row.price >= 1000 ? 'Premium' : 'Standard';

                  return (
                    <tr key={row.id}>
                      <td className="name-cell">
                        <strong>{row.name}</strong>
                        <span>AdventureWorks catalog item</span>
                      </td>
                      <td>{row.color || 'Not assigned'}</td>
                      <td className="amount">₱{row.price.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                      <td><span className={`pill ${statusClass}`}>{statusLabel}</span></td>
                      <td><span className="pill soft">Read only</span></td>
                    </tr>
                  );
                })
              ) : (
                <tr>
                  <td colSpan="5">
                    <div className="empty-state">No products matched the current filters.</div>
                  </td>
                </tr>
              )}
            </tbody>
          </table>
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
