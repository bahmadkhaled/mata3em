import 'package:dio/dio.dart';

import '../../config/flavor_config.dart';
import '../../storage/secure_storage.dart';

class TenantInterceptor extends Interceptor {
  TenantInterceptor(this._storage);

  final SecureStorage _storage;

  @override
  Future<void> onRequest(
    RequestOptions options,
    RequestInterceptorHandler handler,
  ) async {
    final String? slug = FlavorConfig.isCustomer
        ? _storage.getCustomerTenant()
        : await _storage.getTenantSlug();

    if (slug != null && slug.isNotEmpty) {
      options.headers['X-Tenant'] = slug;
    }
    options.headers['Accept'] = 'application/json';
    options.headers['Accept-Language'] = FlavorConfig.isCustomer
        ? _storage.getCustomerLocale()
        : (_storage.getLocale() ?? 'en');
    handler.next(options);
  }
}
