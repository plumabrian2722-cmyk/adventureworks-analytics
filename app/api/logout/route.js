import { NextResponse } from 'next/server';
import { adventureworksAuthCookie } from '../../../lib/auth';

export async function GET(request) {
  const response = NextResponse.redirect(new URL('/login', request.url));
  response.cookies.set(adventureworksAuthCookie(), '', {
    httpOnly: true,
    sameSite: 'lax',
    secure: process.env.NODE_ENV === 'production',
    path: '/',
    maxAge: 0,
  });
  return response;
}
