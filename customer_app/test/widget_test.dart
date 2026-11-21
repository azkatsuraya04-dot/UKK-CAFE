
import 'package:flutter_test/flutter_test.dart';
import 'package:customer/main.dart';

void main() {
  // Memastikan identitas utama Splash Screen tampil.
  testWidgets('Splash Screen menampilkan identitas Kedai Kopi Senja',
      (WidgetTester tester) async {
    await tester.pumpWidget(const KedaiKopiSenjaApp());

    expect(find.text('KEDAI KOPI'), findsOneWidget);
    expect(find.text('Senja'), findsOneWidget);
    expect(
      find.text('Setiap cangkir punya cerita.'),
      findsOneWidget,
    );
  });
}
