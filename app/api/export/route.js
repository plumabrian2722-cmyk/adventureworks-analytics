import { NextResponse } from 'next/server';
import { buildCsv } from '../../../lib/report-utils';
import { getCsvReport } from '../../../lib/report-data';

export async function GET(request) {
  const url = new URL(request.url);
  const page = url.searchParams.get('page');
  const params = Object.fromEntries(url.searchParams.entries());
  delete params.page;

  const report = getCsvReport(page, params);
  if (!report) {
    return new NextResponse('Unknown export target.', { status: 404 });
  }

  const csv = buildCsv(report.headers, report.rows);
  return new NextResponse(csv, {
    headers: {
      'Content-Type': 'text/csv; charset=UTF-8',
      'Content-Disposition': `attachment; filename="${report.filename}"`,
      'Cache-Control': 'no-store',
    },
  });
}
