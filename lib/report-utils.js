export function requestString(searchParams, key, defaultValue = '') {
  const value = searchParams?.[key];
  if (Array.isArray(value)) {
    return String(value[0] ?? defaultValue).trim();
  }

  return typeof value === 'string' ? value.trim() : defaultValue;
}

export function requestFloat(searchParams, key) {
  const value = requestString(searchParams, key, '');
  if (value === '') {
    return null;
  }

  const parsed = Number(value);
  return Number.isFinite(parsed) ? parsed : null;
}

export function requestDate(searchParams, key) {
  const value = requestString(searchParams, key, '');
  if (!value) {
    return null;
  }

  const match = /^\d{4}-\d{2}-\d{2}$/.test(value);
  return match ? value : null;
}

export function requestChoice(searchParams, key, allowed, defaultValue) {
  const value = requestString(searchParams, key, defaultValue);
  return allowed.includes(value) ? value : defaultValue;
}

export function queryString(params = {}) {
  const clean = new URLSearchParams();

  for (const [key, value] of Object.entries(params)) {
    if (value === null || value === undefined || value === '') {
      continue;
    }

    clean.set(key, String(value));
  }

  return clean.toString();
}

export function csvEscape(value) {
  const stringValue = value === null || value === undefined ? '' : String(value);
  return `"${stringValue.replaceAll('"', '""')}"`;
}

export function buildCsv(headers, rows) {
  const lines = [headers.map(csvEscape).join(',')];
  for (const row of rows) {
    lines.push(row.map(csvEscape).join(','));
  }
  return `${lines.join('\n')}\n`;
}
