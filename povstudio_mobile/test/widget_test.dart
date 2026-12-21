import 'package:flutter_test/flutter_test.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:povstudio_mobile/main.dart';

void main() {
  testWidgets('shows the POVSTUDIO splash identity', (tester) async {
    await tester.pumpWidget(const ProviderScope(child: PovStudioApp()));
    expect(find.text('POVSTUDIO'), findsOneWidget);
  });
}
