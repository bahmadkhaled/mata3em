import 'dart:io';

import 'package:flutter/foundation.dart';

enum AppFlavor { owner, customer }

class FlavorConfig {
  FlavorConfig._();

  static late final AppFlavor flavor;

  static bool get isOwner => flavor == AppFlavor.owner;
  static bool get isCustomer => flavor == AppFlavor.customer;

  static String get apiBaseUrl {
    if (kReleaseMode) {
      return 'https://Mata3em.com/api/v1';
    }
    if (Platform.isAndroid) {
      return 'http://10.0.2.2:8000/api/v1';
    }
    return 'http://127.0.0.1:8000/api/v1';
  }
}
