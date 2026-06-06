import { redirect } from 'next/navigation';
import { adventureworksIsLoggedIn } from '../../lib/auth';

export default function LoginPage({ searchParams }) {
  if (adventureworksIsLoggedIn()) {
    redirect('/');
  }

  const error = searchParams?.error ? 'Invalid username or password.' : '';

  return (
    <main className="auth-shell">
      <section className="auth-panel auth-hero">
        <div className="brand-block auth-brand">
          <p className="brand-kicker">Secure Access</p>
          <h1 className="auth-brand-title">AdventureWorks</h1>
          <p className="brand-copy">A cleaner analytics workspace for products, revenue, and customer trends.</p>
          <div className="auth-badges" aria-label="Login highlights">
            <span className="auth-badge">Internal portal</span>
            <span className="auth-badge">Secure session</span>
            <span className="auth-badge">Read-only reports</span>
          </div>
        </div>

        <div className="auth-metrics">
          <article className="auth-metric">
            <span>Products</span>
            <strong>Catalog</strong>
            <p>Browse product performance in a focused layout.</p>
          </article>
          <article className="auth-metric warm">
            <span>Sales</span>
            <strong>Revenue</strong>
            <p>Review the highest-value records and trends.</p>
          </article>
          <article className="auth-metric success">
            <span>Customers</span>
            <strong>Audience</strong>
            <p>Check customer coverage and value segments.</p>
          </article>
        </div>

        <div className="sidebar-note auth-note">
          <span className="status-dot"></span>
          <div>
            <strong>Protected workspace</strong>
            <p>Use the dashboard account to access all reports.</p>
          </div>
        </div>
      </section>

      <section className="auth-card auth-form-card">
        <div className="auth-form-header">
          <p className="eyebrow">Sign In</p>
          <h2>Welcome back</h2>
          <p className="auth-copy">Enter your dashboard credentials to continue into the AdventureWorks analytics workspace.</p>
        </div>

        {error ? <div className="auth-error">{error}</div> : null}

        <form method="POST" action="/api/login" className="auth-form">
          <label>
            <span>Username</span>
            <input type="text" name="username" autoComplete="username" placeholder="admin" required />
          </label>
          <label>
            <span>Password</span>
            <input type="password" name="password" autoComplete="current-password" placeholder="adventureworks" required />
          </label>
          <button type="submit" className="auth-button">Sign in</button>
        </form>

        <div className="auth-hint">
          Demo login: <strong>admin</strong> / <strong>adventureworks</strong>
        </div>
      </section>
    </main>
  );
}
