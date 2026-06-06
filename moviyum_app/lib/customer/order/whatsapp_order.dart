import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/models/analytics_summary.dart';
import '../../core/utils/whatsapp_helper.dart';
import '../cart/cart_item.dart';
import '../menu/menu_provider.dart';

class WhatsAppOrder {
  WhatsAppOrder._();

  static Future<void> place({
    required WidgetRef ref,
    required String token,
    required PublicMenu menu,
    required List<CartLine> lines,
  }) async {
    final phone = menu.branch.whatsapp ?? menu.branch.phone;
    if (phone == null || phone.isEmpty) return;

    final message = WhatsAppHelper.buildOrderMessage(
      items: lines,
      branch: menu.branch,
      qr: menu.qrCode,
      currency: menu.currency,
    );

    await WhatsAppHelper.openWhatsApp(phone: phone, message: message);
    await trackWhatsappClick(ref, token);
  }
}
