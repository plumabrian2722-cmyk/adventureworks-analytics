import { queryString } from './report-utils';

const PRODUCTS = [
  { id: 1, name: 'Mountain-100 Black, 38', color: 'Black', price: 3374.99 },
  { id: 2, name: 'Mountain-200 Silver, 42', color: 'Silver', price: 2319.99 },
  { id: 3, name: 'Road-150 Red, 44', color: 'Red', price: 3578.27 },
  { id: 4, name: 'Road-650 Black, 52', color: 'Black', price: 782.99 },
  { id: 5, name: 'Touring-3000 Blue, 54', color: 'Blue', price: 742.35 },
  { id: 6, name: 'HL Mountain Tire', color: 'Black', price: 34.99 },
  { id: 7, name: 'Water Bottle - 30 oz.', color: 'Blue', price: 4.99 },
  { id: 8, name: 'Bike Stand', color: 'Silver', price: 159.0 },
  { id: 9, name: 'Mountain Bike Socks', color: 'White', price: 8.95 },
  { id: 10, name: 'All-Purpose Bike Pump', color: 'Black', price: 17.95 },
  { id: 11, name: 'Sport-100 Helmet, Blue', color: 'Blue', price: 34.99 },
  { id: 12, name: 'Sport-100 Helmet, Red', color: 'Red', price: 34.99 },
  { id: 13, name: 'Short-Sleeve Classic Jersey, L', color: 'Yellow', price: 53.99 },
  { id: 14, name: 'Half-Finger Gloves, L', color: 'Black', price: 24.49 },
  { id: 15, name: 'Front Derailleur', color: null, price: 91.95 },
];

const CUSTOMERS = [
  { id: 1, firstName: 'Ava', lastName: 'Reyes', email: 'ava.reyes@example.com', gender: 'F', income: 120000 },
  { id: 2, firstName: 'Noah', lastName: 'Lim', email: 'noah.lim@example.com', gender: 'M', income: 98000 },
  { id: 3, firstName: 'Mia', lastName: 'Santos', email: 'mia.santos@example.com', gender: 'F', income: 134500 },
  { id: 4, firstName: 'Ethan', lastName: 'Cruz', email: 'ethan.cruz@example.com', gender: 'M', income: 86000 },
  { id: 5, firstName: 'Zoe', lastName: 'Tan', email: 'zoe.tan@example.com', gender: 'F', income: 157500 },
  { id: 6, firstName: 'Liam', lastName: 'Navarro', email: 'liam.navarro@example.com', gender: 'M', income: 74000 },
  { id: 7, firstName: 'Sophia', lastName: 'Garcia', email: 'sophia.garcia@example.com', gender: 'F', income: 112000 },
  { id: 8, firstName: 'Daniel', lastName: 'Torres', email: 'daniel.torres@example.com', gender: 'M', income: 165000 },
  { id: 9, firstName: 'Chloe', lastName: 'Diaz', email: 'chloe.diaz@example.com', gender: 'F', income: 69000 },
  { id: 10, firstName: 'Lucas', lastName: 'Mendoza', email: 'lucas.mendoza@example.com', gender: 'M', income: 101000 },
  { id: 11, firstName: 'Ella', lastName: 'Molina', email: 'ella.molina@example.com', gender: 'F', income: 88000 },
  { id: 12, firstName: 'Gabriel', lastName: 'Flores', email: 'gabriel.flores@example.com', gender: 'M', income: 123000 },
];

const SALES = [
  { id: 1, date: '2026-01-06', customerId: 1, productId: 1, salesAmount: 3374.99 },
  { id: 2, date: '2026-01-17', customerId: 3, productId: 3, salesAmount: 3578.27 },
  { id: 3, date: '2026-02-03', customerId: 5, productId: 2, salesAmount: 2319.99 },
  { id: 4, date: '2026-02-14', customerId: 8, productId: 8, salesAmount: 159.0 },
  { id: 5, date: '2026-02-21', customerId: 10, productId: 11, salesAmount: 34.99 },
  { id: 6, date: '2026-03-02', customerId: 2, productId: 4, salesAmount: 782.99 },
  { id: 7, date: '2026-03-08', customerId: 7, productId: 13, salesAmount: 53.99 },
  { id: 8, date: '2026-03-19', customerId: 4, productId: 10, salesAmount: 17.95 },
  { id: 9, date: '2026-04-04', customerId: 6, productId: 5, salesAmount: 742.35 },
  { id: 10, date: '2026-04-12', customerId: 9, productId: 7, salesAmount: 4.99 },
  { id: 11, date: '2026-04-22', customerId: 12, productId: 6, salesAmount: 34.99 },
  { id: 12, date: '2026-05-01', customerId: 11, productId: 14, salesAmount: 24.49 },
  { id: 13, date: '2026-05-07', customerId: 8, productId: 1, salesAmount: 3374.99 },
  { id: 14, date: '2026-05-16', customerId: 5, productId: 3, salesAmount: 3578.27 },
  { id: 15, date: '2026-05-23', customerId: 2, productId: 12, salesAmount: 34.99 },
  { id: 16, date: '2026-05-28', customerId: 10, productId: 9, salesAmount: 8.95 },
  { id: 17, date: '2026-06-02', customerId: 1, productId: 15, salesAmount: 91.95 },
  { id: 18, date: '2026-06-04', customerId: 3, productId: 2, salesAmount: 2319.99 },
];

function toMoney(value) {
  return Number(value || 0);
}

function normalize(value) {
  return String(value || '').toLowerCase().trim();
}

function fullName(person) {
  return `${person.firstName || ''} ${person.lastName || ''}`.trim();
}

function currentMonthLabel(dateValue) {
  return dateValue.slice(0, 7);
}

function sortRows(rows, sort, sortMap) {
  const comparator = sortMap[sort];
  return [...rows].sort(comparator);
}

function getProductFilters(searchParams) {
  const search = normalize(searchParams?.search);
  const minPrice = searchParams?.min_price === undefined || searchParams?.min_price === '' ? null : Number(searchParams.min_price);
  const maxPrice = searchParams?.max_price === undefined || searchParams?.max_price === '' ? null : Number(searchParams.max_price);
  const sort = ['price_desc', 'price_asc', 'name_asc'].includes(searchParams?.sort) ? searchParams.sort : 'price_desc';

  const filtered = PRODUCTS.filter((product) => {
    const matchesSearch = normalize(product.name).includes(search);
    const matchesMin = minPrice === null || product.price >= minPrice;
    const matchesMax = maxPrice === null || product.price <= maxPrice;
    return matchesSearch && matchesMin && matchesMax;
  });

  const rows = sortRows(filtered, sort, {
    price_desc: (a, b) => b.price - a.price || a.name.localeCompare(b.name),
    price_asc: (a, b) => a.price - b.price || a.name.localeCompare(b.name),
    name_asc: (a, b) => a.name.localeCompare(b.name),
  }).slice(0, 50);

  return {
    search,
    minPrice,
    maxPrice,
    sort,
    totalProducts: PRODUCTS.length,
    filteredProducts: filtered.length,
    avgPrice: PRODUCTS.reduce((sum, item) => sum + item.price, 0) / PRODUCTS.length,
    coloredProducts: PRODUCTS.filter((item) => item.color).length,
    premiumProducts: PRODUCTS.filter((item) => item.price >= 1000).length,
    rows,
    filtersActive: Boolean(search || minPrice !== null || maxPrice !== null || sort !== 'price_desc'),
  };
}

function getSalesRows(searchParams) {
  const search = normalize(searchParams?.search);
  const fromDate = searchParams?.from_date || null;
  const toDate = searchParams?.to_date || null;
  const minAmount = searchParams?.min_amount === undefined || searchParams?.min_amount === '' ? null : Number(searchParams.min_amount);
  const sort = ['revenue_desc', 'revenue_asc', 'date_desc', 'date_asc'].includes(searchParams?.sort) ? searchParams.sort : 'revenue_desc';

  const joinedRows = SALES.map((sale) => {
    const customer = CUSTOMERS.find((item) => item.id === sale.customerId);
    const product = PRODUCTS.find((item) => item.id === sale.productId);
    return {
      ...sale,
      customerName: fullName(customer || {}),
      customerEmail: customer?.email || '',
      productName: product?.name || 'Unknown product',
      month: currentMonthLabel(sale.date),
    };
  });

  const filtered = joinedRows.filter((sale) => {
    const matchesSearch =
      normalize(sale.customerName).includes(search) ||
      normalize(sale.productName).includes(search);
    const matchesFrom = !fromDate || sale.date >= fromDate;
    const matchesTo = !toDate || sale.date <= toDate;
    const matchesMin = minAmount === null || sale.salesAmount >= minAmount;
    return matchesSearch && matchesFrom && matchesTo && matchesMin;
  });

  const sorted = sortRows(filtered, sort, {
    revenue_desc: (a, b) => b.salesAmount - a.salesAmount || b.date.localeCompare(a.date),
    revenue_asc: (a, b) => a.salesAmount - b.salesAmount || b.date.localeCompare(a.date),
    date_desc: (a, b) => b.date.localeCompare(a.date) || b.salesAmount - a.salesAmount,
    date_asc: (a, b) => a.date.localeCompare(b.date) || b.salesAmount - a.salesAmount,
  }).slice(0, 50);

  const totalRevenue = filtered.reduce((sum, sale) => sum + sale.salesAmount, 0);
  const avgRevenue = filtered.length ? totalRevenue / filtered.length : 0;
  const largestSale = filtered.reduce((max, sale) => Math.max(max, sale.salesAmount), 0);

  const trendMap = new Map();
  for (const sale of filtered) {
    trendMap.set(sale.month, (trendMap.get(sale.month) || 0) + sale.salesAmount);
  }

  const trendLabels = Array.from(trendMap.keys()).sort();
  const trendData = trendLabels.map((label) => Number(trendMap.get(label).toFixed(2)));

  const revenueByProduct = new Map();
  for (const sale of filtered) {
    revenueByProduct.set(sale.productName, (revenueByProduct.get(sale.productName) || 0) + sale.salesAmount);
  }

  const topProducts = Array.from(revenueByProduct.entries())
    .sort((a, b) => b[1] - a[1])
    .slice(0, 5)
    .map(([productName, revenue]) => ({ productName, revenue }));

  return {
    search,
    fromDate,
    toDate,
    minAmount,
    sort,
    rows: sorted,
    trendLabels,
    trendData,
    topProducts,
    totalRevenue,
    avgRevenue,
    largestSale,
    orderCount: filtered.length,
    filtersActive: Boolean(search || fromDate || toDate || minAmount !== null || sort !== 'revenue_desc'),
  };
}

function getCustomerRows(searchParams) {
  const search = normalize(searchParams?.search);
  const gender = ['M', 'F', ''].includes(searchParams?.gender) ? searchParams.gender : '';
  const minIncome = searchParams?.min_income === undefined || searchParams?.min_income === '' ? null : Number(searchParams.min_income);
  const sort = ['income_desc', 'income_asc', 'name_asc'].includes(searchParams?.sort) ? searchParams.sort : 'income_desc';

  const filtered = CUSTOMERS.filter((customer) => {
    const matchesSearch =
      normalize(fullName(customer)).includes(search) ||
      normalize(customer.email).includes(search);
    const matchesGender = !gender || customer.gender === gender;
    const matchesIncome = minIncome === null || customer.income >= minIncome;
    return matchesSearch && matchesGender && matchesIncome;
  });

  const rows = sortRows(filtered, sort, {
    income_desc: (a, b) => b.income - a.income || a.lastName.localeCompare(b.lastName),
    income_asc: (a, b) => a.income - b.income || a.lastName.localeCompare(b.lastName),
    name_asc: (a, b) => a.lastName.localeCompare(b.lastName) || a.firstName.localeCompare(b.firstName),
  }).slice(0, 50);

  const totalCustomers = CUSTOMERS.length;
  const emailCoverage = CUSTOMERS.filter((item) => item.email).length;
  const maleCustomers = CUSTOMERS.filter((item) => item.gender === 'M').length;
  const femaleCustomers = CUSTOMERS.filter((item) => item.gender === 'F').length;

  return {
    search,
    gender,
    minIncome,
    sort,
    rows,
    totalCustomers,
    filteredCustomers: filtered.length,
    emailCoverage,
    maleCustomers,
    femaleCustomers,
    coverageRate: totalCustomers > 0 ? (emailCoverage / totalCustomers) * 100 : 0,
    topCustomers: rows.slice(0, 5),
    filtersActive: Boolean(search || gender || minIncome !== null || sort !== 'income_desc'),
  };
}

export function getOverviewReport() {
  return {
    totalProducts: PRODUCTS.length,
    totalCustomers: CUSTOMERS.length,
    totalSales: SALES.length,
    totalRevenue: SALES.reduce((sum, sale) => sum + sale.salesAmount, 0),
    totalDomains: 3,
  };
}

export function getProductReport(searchParams = {}) {
  return getProductFilters(searchParams);
}

export function getSalesReport(searchParams = {}) {
  return getSalesRows(searchParams);
}

export function getCustomerReport(searchParams = {}) {
  return getCustomerRows(searchParams);
}

export function getCsvReport(page, searchParams = {}) {
  switch (page) {
    case 'products': {
      const report = getProductReport(searchParams);
      return {
        filename: 'adventureworks-products.csv',
        headers: ['Product', 'Color', 'List Price'],
        rows: report.rows.map((row) => [row.name, row.color || '', row.price]),
      };
    }
    case 'customers': {
      const report = getCustomerReport(searchParams);
      return {
        filename: 'adventureworks-customers.csv',
        headers: ['First Name', 'Last Name', 'Email', 'Gender', 'Yearly Income'],
        rows: report.rows.map((row) => [row.firstName, row.lastName, row.email || '', row.gender || '', row.income]),
      };
    }
    case 'sales': {
      const report = getSalesReport(searchParams);
      return {
        filename: 'adventureworks-sales.csv',
        headers: ['Order Date', 'Customer', 'Product', 'Sales Amount'],
        rows: report.rows.map((row) => [row.date, row.customerName, row.productName, row.salesAmount]),
      };
    }
    default:
      return null;
  }
}

export function exportLinkFor(page, params) {
  return `/api/export?${queryString({ page, ...params })}`;
}
