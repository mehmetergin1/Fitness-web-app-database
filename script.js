document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('fitnessForm');
    const resultsSection = document.getElementById('sonuclar');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Form verilerini al
        const boy = parseFloat(document.getElementById('boy').value);
        const kilo = parseFloat(document.getElementById('kilo').value);
        const yas = parseInt(document.getElementById('yas').value);
        const cinsiyet = document.getElementById('cinsiyet').value;
        const aktivite = document.getElementById('aktivite').value;
        const hedef = document.getElementById('hedef').value;

        // VKİ Hesaplama
        const vki = hesaplaVKI(boy, kilo);
        const vkiDurum = getVKIDurum(vki);
        
        // Kalori ihtiyacı hesaplama
        const gunlukKalori = hesaplaKalori(kilo, boy, yas, cinsiyet, aktivite);
        const hedefKalori = hesaplaHedefKalori(gunlukKalori, hedef);

        // Program önerisi
        const program = olusturProgram(vki, hedef);

        // Sonuçları göster
        gosterSonuclar(vki, vkiDurum, hedefKalori, program);
        resultsSection.style.display = 'block';
    });
});

function hesaplaVKI(boy, kilo) {
    const boyMetre = boy / 100;
    return (kilo / (boyMetre * boyMetre)).toFixed(1);
}

function getVKIDurum(vki) {
    if (vki < 18.5) return 'Zayıf';
    if (vki < 24.9) return 'Normal';
    if (vki < 29.9) return 'Fazla Kilolu';
    return 'Obez';
}

function hesaplaKalori(kilo, boy, yas, cinsiyet, aktivite) {
    // Harris-Benedict denklemi
    let bmr;
    if (cinsiyet === 'erkek') {
        bmr = 88.362 + (13.397 * kilo) + (4.799 * boy) - (5.677 * yas);
    } else {
        bmr = 447.593 + (9.247 * kilo) + (3.098 * boy) - (4.330 * yas);
    }

    // Aktivite faktörü
    const aktiviteFaktorleri = {
        'sedanter': 1.2,
        'hafif': 1.375,
        'orta': 1.55,
        'cokaktif': 1.725
    };

    return Math.round(bmr * aktiviteFaktorleri[aktivite]);
}

function hesaplaHedefKalori(gunlukKalori, hedef) {
    switch(hedef) {
        case 'kilo-verme':
            return gunlukKalori - 500;
        case 'kilo-alma':
            return gunlukKalori + 500;
        default:
            return gunlukKalori;
    }
}

function olusturProgram(vki, hedef) {
    let program = {
        antrenman: [],
        beslenmeOnerileri: []
    };

    if (hedef === 'kilo-verme') {
        program.antrenman = [
            '30-45 dakika kardiyovasküler egzersiz (koşu, yüzme, bisiklet)',
            'Haftada 3-4 gün ağırlık çalışması',
            'HIIT (Yüksek Yoğunluklu Interval Antrenman)'
        ];
        program.beslenmeOnerileri = [
            'Protein ağırlıklı beslenme',
            'Kompleks karbonhidratlar tercih edin',
            'Bol su tüketimi (günde en az 2.5-3 litre)',
            'Öğün atlamadan, porsiyon kontrolü yapın'
        ];
    } else if (hedef === 'kilo-alma') {
        program.antrenman = [
            'Haftada 4-5 gün ağırlık çalışması',
            'Temel compound hareketler (squat, deadlift, bench press)',
            'Düşük yoğunluklu kardiyovasküler egzersiz'
        ];
        program.beslenmeOnerileri = [
            'Kalori fazlası oluşturun',
            'Protein alımını artırın (günde 2g/kg)',
            'Sağlıklı yağlar tüketin',
            'Öğün sıklığını artırın (6-7 öğün)'
        ];
    } else {
        program.antrenman = [
            'Haftada 5-6 gün ağırlık çalışması',
            'Bölgesel antrenman programı',
            'Orta yoğunluklu kardiyovasküler egzersiz'
        ];
        program.beslenmeOnerileri = [
            'Dengeli makro besin alımı',
            'Yüksek protein tüketimi',
            'Antrenman öncesi ve sonrası beslenmeye dikkat',
            'Supplement desteği düşünülebilir'
        ];
    }

    return program;
}

function gosterSonuclar(vki, vkiDurum, hedefKalori, program) {
    document.getElementById('vki-sonuc').innerHTML = `
        VKİ Değeriniz: ${vki}<br>
        Durum: ${vkiDurum}
    `;

    document.getElementById('kalori-sonuc').innerHTML = `
        Hedef Günlük Kalori: ${hedefKalori} kcal
    `;

    const programHTML = `
        <h4>Antrenman Programı:</h4>
        <ul>${program.antrenman.map(item => `<li>${item}</li>`).join('')}</ul>
        <h4>Beslenme Önerileri:</h4>
        <ul>${program.beslenmeOnerileri.map(item => `<li>${item}</li>`).join('')}</ul>
    `;
    
    document.getElementById('program-sonuc').innerHTML = programHTML;
} 