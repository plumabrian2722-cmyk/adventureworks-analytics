import { NextResponse } from 'next/server';
import { verifyAuthToken } from './lib/auth';

export function middleware(request) {
  const { pathname } = request.nextUrl;

  if (
    pathname.startsWith('/_next') ||
    pathname === '/login' ||
    pathname.startsWith('/api/login') ||
    pathname.startsWith('/api/logout')
  ) {
    return NextResponse.next();
  }

  const authToken = request.cookies.get('aw_auth')?.value;
  if (!verifyAuthToken(authToken)) {
    const loginUrl = new URL('/login', request.url);
    return NextResponse.redirect(loginUrl);
  }

  return NextResponse.next();
}

export const config = {
  matcher: ['/((?!_next/static|_next/image|favicon.ico).*)'],
};
