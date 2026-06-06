import { adventureworksCurrentUser } from '../lib/auth';

function navItem(href, label, eyebrow, currentPage) {
  const isActive = currentPage === href ? 'active' : '';
  return (
    <a className={`nav-link ${isActive}`} href={href}>
      <span>{label}</span>
      <small>{eyebrow}</small>
    </a>
  );
}

function pageMeta(currentPage) {
  switch (currentPage) {
    case 'products':
      return ['Products Intelligence', 'Catalog performance and pricing depth across the product dimension.'];
    case 'sales':
      return ['Revenue Performance', 'Transaction value, trend direction, and top earning products.'];
    case 'customers':
      return ['Customer Analytics', 'Profile coverage, audience scale, and high-value customers.'];
    default:
      return ['Executive Overview', 'A single workspace for products, sales, and customer reporting.'];
  }
}

export default function WorkspaceShell({ currentPage, currentUser, children }) {
  const [workspaceTitle, workspaceCopy] = pageMeta(currentPage);
  const resolvedUser = currentUser || adventureworksCurrentUser();

  return (
    <div className="app-shell">
      <aside className="sidebar">
        <div className="brand-block">
          <p className="brand-kicker">Business Intelligence</p>
          <h1 className="brand-title">AdventureWorks</h1>
          <p className="brand-copy">A cleaner analytics workspace for products, revenue, and customer trends.</p>
        </div>

        <nav className="sidebar-nav">
          {navItem('/', 'Overview', 'Workspace', currentPage)}
          {navItem('/products', 'Products', 'Catalog health', currentPage)}
          {navItem('/sales', 'Sales', 'Revenue flow', currentPage)}
          {navItem('/customers', 'Customers', 'Audience view', currentPage)}
        </nav>

        <div className="sidebar-note">
          <span className="status-dot"></span>
          <div className="sidebar-note-body">
            <div className="sidebar-note-top">
              <strong>{resolvedUser}</strong>
              <a className="sidebar-logout" href="/api/logout">Log out</a>
            </div>
            <p>Signed in and ready to review the AdventureWorks reports.</p>
          </div>
        </div>
      </aside>

      <main className="main">
        <header className="workspace-header">
          <div>
            <p className="workspace-kicker">Corporate analytics portal</p>
            <h2>{workspaceTitle}</h2>
            <p className="workspace-copy">{workspaceCopy}</p>
          </div>
          <div className="workspace-actions">
            <span className="workspace-chip">Live warehouse</span>
            <span className="workspace-chip subtle">{resolvedUser}</span>
          </div>
        </header>

        {children}
      </main>
    </div>
  );
}
