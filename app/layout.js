import '../style.css';
import BodyClassSync from '../components/BodyClassSync';

export const metadata = {
  title: 'AdventureWorks Analytics',
  description: 'A school-friendly analytics workspace for AdventureWorks reports.',
};

export default function RootLayout({ children }) {
  return (
    <html lang="en">
      <body>
        <BodyClassSync />
        {children}
      </body>
    </html>
  );
}
