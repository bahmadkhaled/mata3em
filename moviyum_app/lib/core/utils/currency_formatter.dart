import 'package:intl/intl.dart';

class CurrencyFormatter {
  CurrencyFormatter._();

  static String format(double amount, {String currencyCode = 'USD'}) {
    return NumberFormat.currency(
      symbol: _symbolFor(currencyCode),
      decimalDigits: 2,
    ).format(amount);
  }

  static String _symbolFor(String code) {
    switch (code.toUpperCase()) {
      case 'USD':
        return r'$';
      case 'EUR':
        return '€';
      case 'GBP':
        return '£';
      case 'SAR':
        return 'SAR ';
      case 'AED':
        return 'AED ';
      case 'MAD':
        return 'MAD ';
      default:
        return '$code ';
    }
  }
}
