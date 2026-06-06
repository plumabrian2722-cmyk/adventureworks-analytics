import { cookies } from 'next/headers';

export const DEMO_USERNAME = 'admin';
export const DEMO_PASSWORD = 'adventureworks';
const AUTH_COOKIE_NAME = 'aw_auth';
const AUTH_TOKEN_PREFIX = 'aw-demo-session';

export function createAuthToken(username) {
  return `${AUTH_TOKEN_PREFIX}:${username}`;
}

export function verifyAuthToken(token) {
  return token === createAuthToken(DEMO_USERNAME);
}

export function authUsernameFromToken(token) {
  if (!verifyAuthToken(token)) {
    return null;
  }

  return DEMO_USERNAME;
}

export function adventureworksIsLoggedIn() {
  return Boolean(authUsernameFromToken(cookies().get(AUTH_COOKIE_NAME)?.value));
}

export function adventureworksCurrentUser() {
  return authUsernameFromToken(cookies().get(AUTH_COOKIE_NAME)?.value) || DEMO_USERNAME;
}

export function adventureworksAuthCookie() {
  return AUTH_COOKIE_NAME;
}

export function canUseDemoAuth(username, password) {
  return username === DEMO_USERNAME && password === DEMO_PASSWORD;
}
