'use client';

import { useEffect } from 'react';
import { usePathname } from 'next/navigation';

export default function BodyClassSync() {
  const pathname = usePathname();

  useEffect(() => {
    document.body.className = pathname === '/login' ? 'auth-body' : '';
  }, [pathname]);

  return null;
}
