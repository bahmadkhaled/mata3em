import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../core/api/api_endpoints.dart';
import '../../core/api/api_providers.dart';
import '../../core/models/user.dart';

final authNotifierProvider =
    AsyncNotifierProvider<AuthNotifier, User?>(AuthNotifier.new);

class AuthNotifier extends AsyncNotifier<User?> {
  @override
  Future<User?> build() async {
    final storage = ref.read(secureStorageProvider);
    final token = await storage.getToken();
    if (token == null) return null;
    try {
      final dio = ref.read(dioProvider);
      final res = await dio.get(ApiEndpoints.me);
      return User.fromJson(res.data['data'] as Map<String, dynamic>);
    } catch (_) {
      await storage.clearAll();
      return null;
    }
  }

  Future<String?> login({
    required String tenantSlug,
    required String email,
    required String password,
  }) async {
    final storage = ref.read(secureStorageProvider);
    await storage.saveTenantSlug(tenantSlug.trim().toLowerCase());

    try {
      final dio = ref.read(dioProvider);
      final res = await dio.post(
        ApiEndpoints.login,
        data: {
          'email': email.trim(),
          'password': password,
          'device_name': 'Mata3em Owner App',
        },
      );
      final data = res.data['data'] as Map<String, dynamic>;
      final token = data['token'] as String;
      final userMap = data['user'] as Map<String, dynamic>;
      final tenantMap = data['tenant'] as Map<String, dynamic>? ?? {};
      await storage.saveToken(token);
      await storage.saveUser(userMap);
      await storage.saveTenantDisplay(
        name: tenantMap['name']?.toString() ?? '',
        brandColor: tenantMap['brand_color']?.toString() ?? '#f97316',
        logoUrl: tenantMap['logo_url']?.toString(),
      );
      final user = User.fromJson(userMap);
      state = AsyncValue.data(user);
      return null;
    } on DioException catch (e) {
      return _messageFromDio(e);
    } catch (_) {
      return 'Something went wrong. Please try again.';
    }
  }

  Future<void> logout() async {
    try {
      final dio = ref.read(dioProvider);
      await dio.post(ApiEndpoints.logout);
    } catch (_) {}
    await ref.read(secureStorageProvider).clearAll();
    state = const AsyncValue.data(null);
  }

  String _messageFromDio(DioException e) {
    final data = e.response?.data;
    if (data is Map && data['message'] != null) {
      return data['message'].toString();
    }
    if (e.response?.statusCode == 401) {
      return 'Invalid email or password.';
    }
    return 'Unable to sign in. Check your connection and try again.';
  }
}
