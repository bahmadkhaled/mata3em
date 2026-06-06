import 'package:flutter/material.dart';

class LocaleHelper {
  LocaleHelper._();

  static bool isRtl(String? locale) {
    if (locale == null) return false;
    return locale.startsWith('ar');
  }

  static Widget wrapRtl({
    required String? locale,
    required Widget child,
  }) {
    if (!isRtl(locale)) return child;
    return Directionality(
      textDirection: TextDirection.rtl,
      child: child,
    );
  }
}
