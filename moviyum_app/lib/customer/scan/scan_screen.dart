import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

import '../../core/api/api_providers.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/qr_url_parser.dart';
import 'scan_provider.dart';

class ScanScreen extends ConsumerStatefulWidget {
  const ScanScreen({super.key});

  @override
  ConsumerState<ScanScreen> createState() => _ScanScreenState();
}

class _ScanScreenState extends ConsumerState<ScanScreen>
    with SingleTickerProviderStateMixin {
  final _controller = MobileScannerController(
    facing: CameraFacing.back,
  );
  late final AnimationController _lineController;

  @override
  void initState() {
    super.initState();
    _lineController = AnimationController(
      vsync: this,
      duration: const Duration(seconds: 2),
    )..repeat(reverse: true);
  }

  @override
  void dispose() {
    _controller.dispose();
    _lineController.dispose();
    super.dispose();
  }

  Future<void> _onDetect(BarcodeCapture capture) async {
    if (ref.read(scanCooldownProvider)) return;
    final raw = capture.barcodes.firstOrNull?.rawValue;
    if (raw == null) return;

    if (!QrUrlParser.isMoviyumMenuUrl(raw)) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('This QR code is not a MoviYum menu'),
          ),
        );
      }
      return;
    }

    final token = QrUrlParser.extractToken(raw);
    final slug = QrUrlParser.extractTenantSlug(raw);
    if (token == null) return;

    ref.read(scanCooldownProvider.notifier).startCooldown();
    if (slug != null) {
      await ref.read(secureStorageProvider).saveCustomerTenant(slug);
    }

    await HapticFeedback.mediumImpact();
    if (mounted) context.go('/menu/$token');
  }

  void _manualEntry() {
    final tokenController = TextEditingController();
    showModalBottomSheet(
      context: context,
      builder: (ctx) => Padding(
        padding: EdgeInsets.only(
          bottom: MediaQuery.viewInsetsOf(ctx).bottom + 16,
          left: 16,
          right: 16,
          top: 16,
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: tokenController,
              decoration: const InputDecoration(
                labelText: 'Menu code',
                hintText: 'Paste token from QR URL',
              ),
            ),
            const SizedBox(height: 12),
            ElevatedButton(
              onPressed: () {
                final token = tokenController.text.trim();
                if (token.isEmpty) return;
                Navigator.pop(ctx);
                context.go('/menu/$token');
              },
              child: const Text('Open menu'),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Stack(
        fit: StackFit.expand,
        children: [
          MobileScanner(
            controller: _controller,
            onDetect: _onDetect,
          ),
          _ScanFrameOverlay(),
          AnimatedBuilder(
            animation: _lineController,
            builder: (context, child) {
              return Align(
                alignment: Alignment(0, -1 + 2 * _lineController.value),
                child: Container(
                  width: MediaQuery.sizeOf(context).width * 0.65,
                  height: 2,
                  color: AppColors.primary,
                ),
              );
            },
          ),
          SafeArea(
            child: Column(
              children: [
                const Padding(
                  padding: EdgeInsets.all(16),
                  child: Text(
                    'MoviYum',
                    style: TextStyle(
                      color: Colors.white,
                      fontSize: 28,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    IconButton(
                      onPressed: () => _controller.switchCamera(),
                      icon: const Icon(Icons.cameraswitch, color: Colors.white),
                    ),
                    IconButton(
                      onPressed: () => _controller.toggleTorch(),
                      icon: const Icon(Icons.flash_on, color: Colors.white),
                    ),
                  ],
                ),
                const Spacer(),
                const Padding(
                  padding: EdgeInsets.symmetric(horizontal: 32),
                  child: Text(
                    'Scan the restaurant QR code to view the menu',
                    textAlign: TextAlign.center,
                    style: TextStyle(color: Colors.white, fontSize: 16),
                  ),
                ),
                TextButton(
                  onPressed: _manualEntry,
                  child: const Text(
                    'Enter menu code manually',
                    style: TextStyle(color: Colors.white),
                  ),
                ),
                const SizedBox(height: 32),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _ScanFrameOverlay extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    return IgnorePointer(
      child: Container(
        color: Colors.black54,
        alignment: Alignment.center,
        child: Container(
          width: MediaQuery.sizeOf(context).width * 0.65,
          height: MediaQuery.sizeOf(context).width * 0.65,
          decoration: BoxDecoration(
            border: Border.all(color: AppColors.primary, width: 3),
            color: Colors.transparent,
          ),
        ),
      ),
    );
  }
}
