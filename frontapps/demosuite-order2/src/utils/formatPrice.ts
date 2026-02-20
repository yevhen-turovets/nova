export function formatPrice(price: number, currency: {code: string, symbol: string}) {
  if (currency.code === 'EUR') {
  // EUR has the ticker on the right
      return price.toFixed(2) + currency.symbol;
  }

  return currency.symbol + price.toFixed(2);
}
