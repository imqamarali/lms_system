// web_webview.dart
// ignore_for_file: avoid_web_libraries_in_flutter

import 'dart:ui' as ui;
import 'package:flutter/material.dart';
import 'package:flutter/widgets.dart';
import 'dart:html' as html;

class WebViewContainer extends StatelessWidget {
  const WebViewContainer({super.key, required this.url});

  final String url;

  @override
  Widget build(BuildContext context) {
    // Register a view type
    final viewID = 'webview-iframe-${url.hashCode}';
    try {
      // ignore: undefined_prefixed_name
      ui.platformViewRegistry.registerViewFactory(
        viewID,
        (int viewId) {
          final iframe = html.IFrameElement()
            ..src = url
            ..style.border = 'none'
            ..width = '100%'
            ..height = '100%'
            ..allowFullscreen = true;

          // Handle iframe load events
          iframe.onLoad.listen((event) {
            debugPrint('Web iframe loaded successfully: ${iframe.src}');
          });

          iframe.onError.listen((event) {
            debugPrint(
              'Web iframe error for URL ${iframe.src}: ${event.toString()}',
            );
          });

          return iframe;
        },
      );
    } catch (e, stackTrace) {
      debugPrint('Error registering web iframe view factory: $e');
      debugPrint('Stack trace: $stackTrace');
    }

    return HtmlElementView(viewType: viewID);
  }
}
