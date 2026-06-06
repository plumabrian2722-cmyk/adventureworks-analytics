import Script from 'next/script';
import WorkspaceShell from '../../components/WorkspaceShell';
import { exportLinkFor, getSalesReport } from '../../lib/report-data';

export default function SalesPage({ searchParams }) {
  const report = getSalesReport(searchParams);
  const salesExportLink = exportLinkFor('sales', {
    search: report.search,
    from_date: report.fromDate,
    to_date: report.toDate,
    min_amount: report.minAmount,
    sort: report.sort,
  });

  return (
    <WorkspaceShell currentPage="sales">
      <div className="main-inner">
        <section className="page-hero">
          <div>
            <p className="eyebrow">Revenue Performance</p>
            <h2>Sales trends with clearer hierarchy</h2>
            <p className="page-copy">This page now surfaces revenue metrics first, then the trendline and highest-value transactions so it reads like an analytics dashboard instead of a raw sales list.</p>
          </div>
          <div className="hero-stats">
            <div className="hero-stat">
              <strong>₱{report.totalRevenue.toLocaleString(undefined, { maximumFractionDigits: 0 })}</strong>
              <label>Revenue in view</label>
            </div>
            <div className="hero-stat">
              <strong>{report.orderCount.toLocaleString()}</strong>
              <label>Transactions in view</label>
            </div>
          </div>
        </section>

        <section className="metrics-grid">
          <article className="metric-card">
            <h3>Total revenue</h3>
            <strong>₱{report.totalRevenue.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong>
            <span>Overall sales value recorded in the fact table.</span>
          </article>
          <article className="metric-card warm">
            <h3>Average sale</h3>
            <strong>₱{report.avgRevenue.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong>
            <span>Mean sales amount per line item.</span>
          </article>
          <article className="metric-card success">
            <h3>Largest sale</h3>
            <strong>₱{report.largestSale.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</strong>
            <span>Highest single sales amount in the dataset.</span>
          </article>
          <article className="metric-card danger">
            <h3>Transactions</h3>
            <strong>{report.orderCount.toLocaleString()}</strong>
            <span>Total fact rows contributing to revenue.</span>
          </article>
        </section>

        <section className="dashboard-grid">
          <article className="panel">
            <div className="panel-header">
              <div>
                <h3>Revenue trend</h3>
                <p>Recent monthly sales totals for a quick directional read.</p>
              </div>
              <span className="badge">6-month view</span>
            </div>
            <p className="results-note">{report.orderCount.toLocaleString()} matching transactions{report.filtersActive ? ' after filters.' : '.'}</p>
            <div className="chart-wrap">
              <canvas id="salesChart"></canvas>
            </div>
          </article>

          <aside className="panel">
            <div className="panel-header">
              <div>
                <h3>Top earning products</h3>
                <p>Highest revenue contributors across the sales fact table.</p>
              </div>
            </div>
            <div className="list-panel">
              {report.topProducts.length ? (
                report.topProducts.map((item) => (
                  <div className="list-item" key={item.productName}>
                    <div>
                      <strong>{item.productName}</strong>
                      <span>Revenue contribution</span>
                    </div>
                    <em>₱{item.revenue.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</em>
                  </div>
                ))
              ) : (
                <div className="empty-state">No revenue leaders matched the current filters.</div>
              )}
            </div>
          </aside>
        </section>

        <section className="panel table-panel">
          <div className="toolbar report-toolbar">
            <div>
              <div className="panel-header">
                <div>
                  <h3>Largest sales records</h3>
                  <p>Top 50 transactions, ordered by the selected priority so outliers stand out faster.</p>
                </div>
                <span className="badge">High-value focus</span>
              </div>
              <p className="results-note">{report.orderCount.toLocaleString()} matching transactions in the current view.</p>
            </div>
            <div className="toolbar-actions">
              <a className="export-link" href={salesExportLink}>Download CSV</a>
              <a className="export-link subtle" href="/sales">Reset</a>
            </div>
          </div>

          <form method="GET" className="filter-bar">
            <label className="filter-field">
              <span>Search</span>
              <input className="search" name="search" placeholder="Search customer or product..." defaultValue={report.search} />
            </label>
            <label className="filter-field">
              <span>From date</span>
              <input className="search" type="date" name="from_date" defaultValue={report.fromDate ?? ''} />
            </label>
            <label className="filter-field">
              <span>To date</span>
              <input className="search" type="date" name="to_date" defaultValue={report.toDate ?? ''} />
            </label>
            <label className="filter-field">
              <span>Min amount</span>
              <input className="search" type="number" name="min_amount" min="0" step="0.01" defaultValue={report.minAmount ?? ''} />
            </label>
            <label className="filter-field">
              <span>Sort by</span>
              <select className="search" name="sort" defaultValue={report.sort}>
                <option value="revenue_desc">Highest value</option>
                <option value="revenue_asc">Lowest value</option>
                <option value="date_desc">Newest</option>
                <option value="date_asc">Oldest</option>
              </select>
            </label>
            <div className="filter-actions">
              <button className="btn" type="submit">Apply filters</button>
            </div>
          </form>

          <table>
            <thead>
              <tr>
                <th>Date</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Sales</th>
                <th>Tier</th>
              </tr>
            </thead>
            <tbody>
              {report.rows.length ? (
                report.rows.map((row) => {
                  const tierClass = row.salesAmount >= report.avgRevenue ? 'good' : 'soft';
                  return (
                    <tr key={row.id}>
                      <td>{row.date}</td>
                      <td className="name-cell">
                        <strong>{row.customerName}</strong>
                        <span>Customer purchase</span>
                      </td>
                      <td>{row.productName}</td>
                      <td className="amount">₱{row.salesAmount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                      <td><span className={`pill ${tierClass}`}>{row.salesAmount >= report.avgRevenue ? 'Above avg' : 'Baseline'}</span></td>
                    </tr>
                  );
                })
              ) : (
                <tr>
                  <td colSpan="5">
                    <div className="empty-state">No sales records matched the current filters.</div>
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

      <Script src="https://cdn.jsdelivr.net/npm/chart.js" strategy="afterInteractive" />
      <Script
        id="sales-chart-init"
        strategy="afterInteractive"
        dangerouslySetInnerHTML={{
          __html: `
            (function () {
              const tryInit = function () {
                const canvas = document.getElementById('salesChart');
                if (!canvas || !window.Chart) return false;
                new window.Chart(canvas, {
                  type: 'line',
                  data: {
                    labels: ${JSON.stringify(report.trendLabels)},
                    datasets: [{
                      label: 'Revenue',
                      data: ${JSON.stringify(report.trendData)},
                      borderColor: '#44c7f4',
                      backgroundColor: 'rgba(68, 199, 244, 0.18)',
                      fill: true,
                      tension: 0.35,
                      borderWidth: 3,
                      pointRadius: 4,
                      pointHoverRadius: 6
                    }]
                  },
                  options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                      legend: {
                        labels: {
                          color: '#ecf4ff'
                        }
                      }
                    },
                    scales: {
                      x: {
                        ticks: { color: '#8ea4bf' },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                      },
                      y: {
                        ticks: { color: '#8ea4bf' },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                      }
                    }
                  }
                });
                return true;
              };

              if (!tryInit()) {
                const interval = setInterval(function () {
                  if (tryInit()) {
                    clearInterval(interval);
                  }
                }, 100);
              }
            })();
          `,
        }}
      />
    </WorkspaceShell>
  );
}
