import 'package:url_launcher/url_launcher.dart';

import '../../customer/cart/cart_item.dart';
import '../models/branch.dart';
import '../models/qr_code.dart';
import 'currency_formatter.dart';

class WhatsAppHelper {
  WhatsAppHelper._();

  static String buildOrderMessage({
    required List<CartLine> items,
    required Branch branch,
    required QrCode? qr,
    String currency = 'USD',
  }) {
    final buffer = StringBuffer()
      ..writeln("Hello! 👋 I'd like to place an order:")
      ..writeln()
      ..writeln('🍽️ *${branch.name}*');

    if (qr != null && qr.label.isNotEmpty) {
      buffer.writeln('📍 Table: ${qr.label}');
    }

    buffer.writeln();
    buffer.writeln('*My Order:*');

    var total = 0.0;
    for (final line in items) {
      final lineTotal = line.item.price * line.quantity;
      total += lineTotal;
      buffer.writeln(
        '- ${line.quantity}x ${line.item.name} — '
        '${CurrencyFormatter.format(lineTotal, currencyCode: currency)}',
      );
    }

    buffer
      ..writeln()
      ..writeln(
        '💰 *Total: ${CurrencyFormatter.format(total, currencyCode: currency)}*',
      )
      ..writeln()
      ..writeln('Thank you!');

    return buffer.toString();
  }

  static String cleanPhone(String phone) =>
      phone.replaceAll(RegExp(r'[^\d]'), '');

  static Future<bool> openWhatsApp({
    required String phone,
    required String message,
  }) async {
    final cleaned = cleanPhone(phone);
    final encoded = Uri.encodeComponent(message);
    final uri = Uri.parse('https://wa.me/$cleaned?text=$encoded');
    return launchUrl(uri, mode: LaunchMode.externalApplication);
  }
}
