import 'package:flutter_riverpod/flutter_riverpod.dart';

final scanCooldownProvider =
    NotifierProvider<ScanCooldown, bool>(ScanCooldown.new);

class ScanCooldown extends Notifier<bool> {
  @override
  bool build() => false;

  void startCooldown() {
    state = true;
    Future.delayed(const Duration(seconds: 2), () {
      state = false;
    });
  }
}
