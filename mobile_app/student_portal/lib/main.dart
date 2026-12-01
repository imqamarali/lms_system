import 'dart:io' show Platform;
import 'package:flutter/foundation.dart' show kIsWeb, debugPrint;
import 'package:flutter/material.dart';
import 'package:webview_flutter/webview_flutter.dart';

// Platform-specific imports
import 'package:webview_flutter_android/webview_flutter_android.dart';
import 'package:webview_flutter_wkwebview/webview_flutter_wkwebview.dart';

import 'mobile_webview.dart' if (dart.library.html) 'web_webview.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();

  try {
    if (!kIsWeb) {
      if (Platform.isAndroid) {
        WebViewPlatform.instance = AndroidWebViewPlatform();
        debugPrint('Configured AndroidWebViewPlatform for WebView.');
      } else if (Platform.isIOS || Platform.isMacOS) {
        WebViewPlatform.instance = WebKitWebViewPlatform();
        debugPrint('Configured WebKitWebViewPlatform for WebView (iOS/macOS).');
      } else {
        debugPrint(
          'Running on unsupported platform for WebView: ${Platform.operatingSystem}',
        );
      }
    } else {
      debugPrint(
        'Running on Flutter web; using HtmlElementView-based WebView implementation.',
      );
    }
  } catch (e, stackTrace) {
    debugPrint('Error configuring WebViewPlatform: $e');
    debugPrint('Stack trace: $stackTrace');
  }

  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'SocietyPro',
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: Colors.deepPurple),
        useMaterial3: true,
      ),
      debugShowCheckedModeBanner: false,
      home: const MyHomePage(),
    );
  }
}

class MyHomePage extends StatefulWidget {
  const MyHomePage({super.key});

  @override
  State<MyHomePage> createState() => _MyHomePageState();
}

class _MyHomePageState extends State<MyHomePage> {
  final GlobalKey<WebViewContainerState> webViewKey =
      GlobalKey<WebViewContainerState>();

  @override
  Widget build(BuildContext context) {
    return PopScope(
      canPop: false,
      child: Scaffold(
        body: WebViewContainer(
          key: webViewKey,
          url: 'https://webixpk.com/supersystems/lms/web/index.php',
        ),
      ),
    );
  }
}
