
#include <iostream>
using namespace std;

double hitungDiskon(double totalBelanja) {
    double diskon;

    if (totalBelanja >= 100000) {
        diskon = totalBelanja * 0.10;
    } 
    else if (totalBelanja >= 50000) {
        diskon = totalBelanja * 0.05;
    } 
    else {
        diskon = 0;
    }

    return diskon;
}

int main() {
    double totalBelanja, diskon, totalBayar;

    cout << "Masukkan total belanja: Rp ";
    cin >> totalBelanja;

    diskon = hitungDiskon(totalBelanja);

    totalBayar = totalBelanja - diskon;

    cout << "\n===== HASIL PERHITUNGAN =====" << endl;
    cout << "Total Belanja : Rp " << totalBelanja << endl;
    cout << "Diskon        : Rp " << diskon << endl;
    cout << "Total Bayar   : Rp " << totalBayar << endl;

    return 0;
}
