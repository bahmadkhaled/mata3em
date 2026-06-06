import 'package:dio/dio.dart';

class RetryInterceptor extends Interceptor {
  RetryInterceptor(this._dio);

  final Dio _dio;

  @override
  Future<void> onError(
    DioException err,
    ErrorInterceptorHandler handler,
  ) async {
    final status = err.response?.statusCode;
    final shouldRetry = status != null && status >= 500;
    final alreadyRetried = err.requestOptions.extra['retried'] == true;

    if (!shouldRetry || alreadyRetried) {
      handler.next(err);
      return;
    }

    err.requestOptions.extra['retried'] = true;
    try {
      final response = await _dio.fetch(err.requestOptions);
      handler.resolve(response);
    } on DioException catch (retryErr) {
      handler.next(retryErr);
    }
  }
}
