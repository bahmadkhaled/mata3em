import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/api/api_endpoints.dart';
import '../../core/api/api_providers.dart';
import '../../core/models/analytics_summary.dart';

final customerMenuProvider =
    FutureProvider.family<PublicMenu, String>((ref, token) async {
  final dio = ref.read(dioProvider);
  final res = await dio.get('${ApiEndpoints.publicMenu}/$token');
  final menu = PublicMenu.fromJson(res.data['data'] as Map<String, dynamic>);
  await trackEvent(dio, token, 'view');
  return menu;
});

Future<void> trackEvent(Dio dio, String token, String event) async {
  try {
    await dio.post(ApiEndpoints.track, data: {
      'token': token,
      'event': event,
    });
  } catch (_) {}
}

Future<void> trackWhatsappClick(WidgetRef ref, String token) async {
  final dio = ref.read(dioProvider);
  await trackEvent(dio, token, 'whatsapp_click');
}
