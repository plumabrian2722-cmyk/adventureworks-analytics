import { NextResponse } from 'next/server';
import { canUseDemoAuth, createAuthToken, adventureworksAuthCookie } from '../../../lib/auth';

export async function POST(request) {
  const formData = await request.formData();
  const username = String(formData.get('username') || '').trim();
  const password = String(formData.get('password') || '');

  if (!canUseDemoAuth(username, password)) {
    return NextResponse.redirect(new URL('/login?error=1', request.url));
  }

  const response = NextResponse.redirect(new URL('/', request.url));
  response.cookies.set(adventureworksAuthCookie(), createAuthToken(username), {
    httpOnly: true,
    sameSite: 'lax',
    secure: process.env.NODE_ENV === 'production',
    path: '/',
    maxAge: 60 * 60 * 24 * 7,
  });
  return response;
}
