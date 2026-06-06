import WorkspaceShell from '../../components/WorkspaceShell';
import { exportLinkFor, getCustomerReport } from '../../lib/report-data';

export default function CustomersPage({ searchParams }) {
  const report = getCustomerReport(searchParams);
  const customerExportLink = exportLinkFor('customers', {
    search: report.search,
    gender: report.gender,
    min_income: report.minIncome,
    sort: report.sort,
  });

  return (
    <WorkspaceShell currentPage="customers">
      <div className="main-inner">
        <section className="page-hero">
          <div>
            <p className="eyebrow">Customer Analytics</p>
            <h2>Audience visibility with stronger context</h2>
            <p className="page-copy">The customer page now emphasizes profile coverage and high-value segments first, making it feel more like an executive view of your audience than a plain contact list.</p>
          </div>
          <div className="hero-stats">
            <div className="hero-stat">
              <strong>{report.totalCustomers.toLocaleString()}</strong>
              <label>Customer records</label>
            </div>
            <div className="hero-stat">
              <strong>{report.filteredCustomers.toLocaleString()}</strong>
              <label>Matching audience</label>
            </div>
          </div>
        </section>

        <section className="metrics-grid">
          <article className="metric-card">
            <h3>Total customers</h3>
            <strong>{report.totalCustomers.toLocaleString()}</strong>
            <span>Total profiles available in the warehouse dimension.</span>
          </article>
          <article className="metric-card warm">
            <h3>Profiles with email</h3>
            <strong>{report.emailCoverage.toLocaleString()}</strong>
            <span>Customers with contactable email addresses on record.</span>
          </article>
          <article className="metric-card success">
            <h3>Male customers</h3>
            <strong>{report.maleCustomers.toLocaleString()}</strong>
            <span>Profiles marked with gender code M.</span>
          </article>
          <article className="metric-card danger">
            <h3>Female customers</h3>
            <strong>{report.femaleCustomers.toLocaleString()}</strong>
            <span>Profiles marked with gender code F.</span>
          </article>
        </section>

        <section className="dashboard-grid">
          <article className="panel">
            <div className="panel-header">
              <div>
                <h3>Top income customers</h3>
                <p>A quick look at the highest yearly income values in the customer dimension.</p>
              </div>
              <span className="badge">Segment spotlight</span>
            </div>
            <p className="results-note">{report.filteredCustomers.toLocaleString()} matching customers {report.filtersActive ? 'after filters.' : 'in the audience.'}</p>
            <div className="list-panel">
              {report.topCustomers.length ? (
                report.topCustomers.map((row) => (
                  <div className="list-item" key={row.id}>
                    <div>
                      <strong>{`${row.firstName} ${row.lastName}`.trim()}</strong>
                      <span>Estimated yearly income</span>
                    </div>
                    <em>₱{row.income.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</em>
                  </div>
                ))
              ) : (
                <div className="empty-state">No high-value customers matched the current filters.</div>
              )}
            </div>
          </article>

          <aside className="panel">
            <div className="panel-header">
              <div>
                <h3>Coverage summary</h3>
                <p>Simple ratio checks that help explain how complete the customer dimension is.</p>
              </div>
            </div>
            <div className="list-panel">
              <div className="list-item">
                <div>
                  <strong>Email coverage</strong>
                  <span>Profiles with email addresses</span>
                </div>
                <em>{report.coverageRate.toFixed(1)}%</em>
              </div>
              <div className="list-item">
                <div>
                  <strong>Gender split</strong>
                  <span>Male vs female coded records</span>
                </div>
                <em>{(report.maleCustomers + report.femaleCustomers).toLocaleString()}</em>
              </div>
              <div className="list-item">
                <div>
                  <strong>Dimension scale</strong>
                  <span>Total addressable customer profiles</span>
                </div>
                <em>{report.totalCustomers.toLocaleString()}</em>
              </div>
            </div>
          </aside>
        </section>

        <section className="panel table-panel">
          <div className="toolbar report-toolbar">
            <div>
              <div className="panel-header">
                <div>
                  <h3>Customer directory</h3>
                  <p>Top 50 customers ranked by yearly income to keep higher-value records at the top of the view.</p>
                </div>
              </div>
              <p className="results-note">{report.filteredCustomers.toLocaleString()} matching customer profiles.</p>
            </div>
            <div className="toolbar-actions">
              <a className="export-link" href={customerExportLink}>Download CSV</a>
              <a className="export-link subtle" href="/customers">Reset</a>
            </div>
          </div>

          <form method="GET" className="filter-bar">
            <label className="filter-field">
              <span>Search</span>
              <input className="search" name="search" placeholder="Search name or email..." defaultValue={report.search} />
            </label>
            <label className="filter-field">
              <span>Gender</span>
              <select className="search" name="gender" defaultValue={report.gender}>
                <option value="">All</option>
                <option value="M">Male</option>
                <option value="F">Female</option>
              </select>
            </label>
            <label className="filter-field">
              <span>Min income</span>
              <input className="search" type="number" name="min_income" min="0" step="0.01" defaultValue={report.minIncome ?? ''} />
            </label>
            <label className="filter-field">
              <span>Sort by</span>
              <select className="search" name="sort" defaultValue={report.sort}>
                <option value="income_desc">Highest income</option>
                <option value="income_asc">Lowest income</option>
                <option value="name_asc">Name</option>
              </select>
            </label>
            <div className="filter-actions">
              <button className="btn" type="submit">Apply filters</button>
            </div>
          </form>

          <div className="panel-header">
            <div>
              <h3>Priority profiles</h3>
              <p>Filtered customer records ready for review and follow-up.</p>
            </div>
          </div>

          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Income</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              {report.rows.length ? (
                report.rows.map((row) => {
                  const incomeClass = row.income >= 100000 ? 'good' : 'soft';
                  const statusLabel = row.income >= 100000 ? 'High value' : 'Core segment';

                  return (
                    <tr key={row.id}>
                      <td className="name-cell">
                        <strong>{`${row.firstName} ${row.lastName}`.trim()}</strong>
                        <span>Customer profile</span>
                      </td>
                      <td>{row.email || 'No email on file'}</td>
                      <td>{row.gender || 'N/A'}</td>
                      <td className="amount">₱{row.income.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                      <td><span className={`pill ${incomeClass}`}>{statusLabel}</span></td>
                    </tr>
                  );
                })
              ) : (
                <tr>
                  <td colSpan="5">
                    <div className="empty-state">No customers matched the current filters.</div>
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
