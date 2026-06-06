import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart';

import '../config/flavor_config.dart';
import '../storage/secure_storage.dart';
import 'interceptors/auth_interceptor.dart';
import 'interceptors/retry_interceptor.dart';
import 'interceptors/tenant_interceptor.dart';

class ApiClient {
  ApiClient(SecureStorage storage) {
    _dio = Dio(
      BaseOptions(
        baseUrl: FlavorConfig.apiBaseUrl,
        connectTimeout: const Duration(seconds: 30),
        receiveTimeout: const Duration(seconds: 30),
        headers: const {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ),
    );

    _dio.interceptors.addAll([
      TenantInterceptor(storage),
      AuthInterceptor(storage),
      if (kDebugMode)
        LogInterceptor(
          requestBody: true,
          responseBody: true,
          logPrint: (o) => debugPrint(o.toString()),
        ),
      RetryInterceptor(_dio),
    ]);
  }

  late final Dio _dio;

  Dio get dio => _dio;
}
