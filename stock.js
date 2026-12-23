// STOCK DU GARAGE : une ligne par véhicule. Pour en retirer un, supprimez sa ligne.
// [photo, marque, modèle, version, année, km, énergie, boîte, puissance, garantie en mois (0 = à préciser), prix, page sur starkar.fr, catégorie]
window.STOCK=[
['01','Audi','A1 Sportback','1.4 TDI 90 Ultra Ambiente',2016,86000,'Diesel','Manuelle',90,3,9990,'audi-a1-sportback-1-4-tdi-90ch-ultra-ambiente-2016','Citadine'],
['02','Audi','A3 Sportback','30 TDI 116 Business Line',2021,105428,'Diesel','Manuelle',116,12,19490,'audi-a3-sportback-30-tdi-116ch-business-line-2021-2','Berline et compacte'],
['03','Audi','Q3','35 TDI 150 S line S tronic 7',2019,87200,'Diesel','Automatique',150,0,24990,'audi-q3-35-tdi-150ch-124g-s-line-s-tronic-7-2019-3','SUV'],
['04','BMW','M3','(G80) 3.0 510 Competition M xDrive',2022,59000,'Essence','Automatique',510,12,94990,'bmw-m3-g80-3-0-510ch-competition-m-xdrive-2022-2','Sportive'],
['05','BMW','M3 Touring','(G81) 3.0 530 Competition M xDrive',2025,13000,'Essence','Automatique',530,12,99990,'bmw-m3-touring-g81-3-0-530ch-competition-m-xdrive-2025','Sportive'],
['06','BMW','Série 3','(E90) 320d 177 Confort',2007,264700,'Diesel','Manuelle',177,3,3990,'bmw-serie-3-e90-320d-177ch-confort-2007','Berline et compacte'],
['07','BMW','Série 5','(F10) M550dA xDrive 381',2015,243667,'Diesel','Automatique',381,3,15770,'bmw-serie-5-f10-m550da-xdrive-381ch-2015-4','Berline et compacte'],
['08','BMW','Série 5 Touring','(F11) M550dA xDrive 381',2016,195000,'Diesel','Automatique',381,6,19990,'bmw-serie-5-touring-f11-m550da-xdrive-381ch-2016-2','Break'],
['09','BMW','X3','(F25) xDrive30dA 258 xLine',2015,225600,'Diesel','Automatique',258,3,13990,'bmw-x3-f25-xdrive30da-258ch-xline-2015','SUV'],
['10','Citroën','Ami','Ami Ami',2022,13500,'Électrique','Automatique',0,3,6990,'citroen-ami-ami-ami-2022-2','Citadine'],
['11','Citroën','Berlingo Van','M Diesel 130 automatique XTR',2025,56000,'Diesel','Automatique',131,12,19990,'citroen-berlingo-van-m-diesel-130ch-automatique-xtr-2025','Utilitaire'],
['12','Citroën','C3','1.4 HDi 70 FAP Business',2014,183000,'Diesel','Manuelle',68,3,5690,'citroen-c3-1-4-hdi70-fap-business-2014','Citadine'],
['13','Fiat','500','1.0 70 BSG S&S Dolcevita',2021,82000,'Essence','Manuelle',69,12,11490,'fiat-500-1-0-70ch-bsg-ss-dolcevita-2021-2','Citadine'],
['14','Fiat','Punto','80 Cosy 5 portes',2001,68726,'Essence','Manuelle',80,3,3990,'fiat-punto-80-cosy-5p-2001','Citadine'],
['15','Honda','Accord Tourer','2.2 i-DTEC Executive BA',2009,364592,'Diesel','Automatique',150,3,4990,'honda-accord-tourer-2-2-i-dtec-executive-ba-2009','Break'],
['16','Lancia','Ypsilon','1.2 3 portes',2004,126588,'Essence','Manuelle',60,3,3990,'lancia-ypsilon-1-2-3p-2004-2','Citadine'],
['17','Mercedes','Classe C Break','220 CDI Classic Edition BV6',2005,265820,'Diesel','Manuelle',150,3,4590,'mercedes-classe-c-break-220-cdi-classic-edition-bv6-2005','Break'],
['18','Mercedes','GLC Coupé','220 d 197 AMG Line 4Matic 9G-Tronic',2023,152600,'Diesel','Automatique',197,12,34990,'mercedes-glc-coupe-220-d-197ch-amg-line-4matic-9g-tronic-2023','SUV'],
['19','Mercedes','Vito Fourgon','116 CDI Mixto Long Pro 9G-Tronic',2024,27157,'Diesel','Automatique',163,12,44990,'mercedes-vito-fg-116-cdi-mixto-long-pro-propulsion-9g-tronic-2024','Utilitaire'],
['20','Mini','5 portes','Cooper 136 Edition Greenwich BVA7',2020,103000,'Essence','Automatique',136,12,15490,'mini-mini-5-portes-cooper-136ch-edition-greenwich-bva7-2020','Citadine'],
['21','Peugeot','208','1.2 Hybrid 100 GT e-DCS6',2025,19900,'Essence','Automatique',101,12,19990,'peugeot-208-1-2-hybrid-100ch-gt-e-dcs6-2025-2','Citadine'],
['22','Peugeot','308 SW','1.6 HDi 110 FAP Premium',2009,295755,'Diesel','Manuelle',0,3,3490,'peugeot-308-sw-1-6-hdi110-fap-premium-2009','Break'],
['23','Porsche','911 Targa','(991) 3.0 420 4S PDK',2016,79000,'Essence','Automatique',420,6,119990,'porsche-911-targa-991-3-0-420ch-4s-pdk-2016-2','Sportive'],
['24','Porsche','Cayenne','(9YA) 2.9 V6 440 S',2019,109500,'Essence','Automatique',440,12,44990,'porsche-cayenne-9ya-2-9-v6-440ch-s-2019','SUV'],
['25','Porsche','Macan','(95B) 3.6 V6 440 Turbo Pack Performance PDK',2019,99600,'Essence','Automatique',440,12,66990,'porsche-macan-95b-3-6-v6-440ch-turbo-pack-performance-pdk-2019','SUV'],
['26','Renault','Master III Fourgon','F3300 L2H2 2.3 dCi 135 Confort',2019,134100,'Diesel','Manuelle',135,3,14990,'renault-master-iii-fg-f3300-l2h2-2-3-dci-135ch-confort-euro6-2019-2','Utilitaire'],
['27','Toyota','RAV4','115 D-4D GX 5 portes',2003,272838,'Diesel','Manuelle',116,3,3490,'toyota-rav4-115-d-4d-gx-5p-2003-2','SUV'],
['28','Toyota','RAV4','197 Hybride Design Business 2WD',2017,134000,'Hybride','Automatique',155,12,17440,'toyota-rav4-197-hybride-design-business-2wd-cvt-2017','SUV'],
['29','Toyota','RAV4','2.5 Hybride 218 Lounge 2WD',2024,35960,'Hybride','Automatique',178,12,39490,'toyota-rav4-2-5-hybride-218ch-lounge-2wd-my24-2024','SUV'],
['30','Volkswagen','Polo','1.0 MPI 65 Confortline Business',2018,132665,'Essence','Manuelle',65,3,8990,'volkswagen-polo-1-0-mpi-65ch-confortline-business-2018','Citadine'],
['32','Volkswagen','Transporter Fourgon','2.8T L1H1 2.0 TDI 150 Business Line',2020,135047,'Diesel','Manuelle',150,12,24990,'volkswagen-transporter-fg-2-8t-l1h1-2-0-tdi-150ch-business-line-2020-2','Utilitaire'],
['31','Volvo','XC40','B3 163 Plus DCT 7',2023,84200,'Essence','Automatique',163,6,25990,'volvo-xc40-b3-163ch-plus-dct-7-2023-2','SUV'],
];
// Grande vitrine de l'accueil : [voiture, photo]
window.VITRINE=[['05','05-a'],['23','23-a'],['29','29-a'],['03','03-a']];
// Voitures à la une sous la vitrine
window.UNE=['31','25','21','04','32','13'];
// Photo des cartes, puis galerie de chaque fiche (la première est en haut de page).
// Après l'import depuis l'espace garage, toutes les photos de galerie/ prennent le relais.
window.GRAND={"01": "01-p", "02": "02-p", "03": "03-p", "04": "04-p", "05": "05-a", "06": "06-p", "07": "07-p", "08": "08-p", "09": "09-p", "10": "10-p", "11": "11-p", "12": "12-p", "13": "13-p", "14": "14-p", "15": "15-p", "17": "17-p", "18": "18-p", "19": "19-p", "20": "20-p", "21": "21-p", "22": "22-p", "23": "23-b", "25": "25-p", "26": "26-p", "27": "27-p", "28": "28-p", "29": "29-b", "30": "30-p", "31": "31-p", "32": "32-p"};
window.GALERIE={
'01':["01-p", "01", "01-i"],
'02':["02-p", "02", "02-r", "02-i"],
'03':["03-p", "03-a"],
'04':["04-p", "04", "04-r", "04-i"],
'05':["05-a", "05-e", "05-b", "05-c", "05-f", "05-d"],
'06':["06-p", "06", "06-i"],
'07':["07-p", "07", "07-r", "07-i"],
'08':["08-p", "08", "08-r", "08-i"],
'09':["09-p", "09", "09-r", "09-i"],
'10':["10-p", "10", "10-r"],
'11':["11-p", "11", "11-i", "11-m"],
'12':["12-p", "12", "12-s", "12-i"],
'13':["13-p", "13", "13-r", "13-i"],
'14':["14-p", "14", "14-s", "14-i"],
'15':["15-p", "15", "15-r", "15-i"],
'16':["16-p", "16", "16-q", "16-i", "16-m"],
'17':["17-p", "17", "17-i"],
'18':["18-p", "18", "18-r", "18-i"],
'19':["19-p", "19", "19-r", "19-i"],
'20':["20-p", "20", "20-r", "20-i"],
'21':["21-p", "21-a", "21-m"],
'22':["22-p", "22", "22-i", "22-s"],
'23':["23-b", "23-a", "23-c", "23-e"],
'24':["24-p", "24", "24-q", "24-r", "24-c", "24-s"],
'25':["25-p", "25", "25-r", "25-i"],
'26':["26-p", "26", "26-s", "26-i"],
'27':["27-p", "27", "27-i", "27-m"],
'28':["28-p", "28", "28-i"],
'29':["29-a", "29-b", "29", "29-d", "29-c"],
'30':["30-p", "30", "30-c", "30-i"],
'31':["31-p", "31", "31-r", "31-b", "31-i", "31-c", "31-s", "31-m", "31-e"],
'32':["32-p", "32", "32-r", "32-c", "32-m", "32-i", "32-s"]
};
// Photos déjà travaillées en studio : elles gardent leur place après l'import. null = photo écartée.
window.PRO={"cccc-11-423": "31-p", "cccc-11-422": "31", "cccc-11-430": "31-r", "cccc-11-428": "31-b", "cccc-11-439": "31-i", "cccc-11-437": "31-c", "cccc-11-438": "31-s", "cccc-11-433": "31-m", "cccc-11-434": "31-e", "cccc-25-103": "32-p", "cccc-25-102": "32", "cccc-25-108": "32-r", "cccc-25-112": "32-c", "cccc-25-110": "32-m", "cccc-25-115": "32-i", "cccc-25-118": "32-s", "cccc-54-921": "26", "cccc-53-897": "09", "cccc-6-888": "03", "cccc-48-831": "30", "cccc-44-792": "17", "cccc-43-768": "28", "cccc-13-806": "27", "cccc-41-725": "06", "cccc-39-681": "12", "cccc-38-664": "01", "cccc-36-624": "18", "cccc-34-577": "25", "cccc-9-168": "04", "cccc-10-448": "08", "cccc-23-149": "11", "cccc-28-53": "07", "cccc-26-78": "20", "cccc-21-332": "19", "cccc-20-197": "13", "cccc-18-358": "02", "cccc-12-398": "15", "cccc-4-23": "10", "cccc-32-541": "21", "cccc-33-564": "14", "cccc-29-504": "22", "cccc-40-692": "05-e", "cccc-42-767": "29", "cccc-17-230": "23-a", "cccc-54-922": "26-p", "cccc-53-898": "09-p", "cccc-6-889": "03-p", "cccc-48-832": "30-p", "cccc-44-793": "17-p", "cccc-43-769": "28-p", "cccc-13-807": "27-p", "cccc-41-726": "06-p", "cccc-39-682": "12-p", "cccc-38-665": "01-p", "cccc-36-625": "18-p", "cccc-34-578": "25-p", "cccc-9-169": "04-p", "cccc-10-449": "08-p", "cccc-23-150": "11-p", "cccc-28-54": "07-p", "cccc-26-79": "20-p", "cccc-21-333": "19-p", "cccc-20-198": "13-p", "cccc-18-359": "02-p", "cccc-12-399": "15-p", "cccc-4-24": "10-p", "cccc-32-542": "21-p", "cccc-33-565": "14-p", "cccc-29-505": "22-p", "cccc-54-928": "26-s", "cccc-54-934": "26-i", "cccc-53-904": "09-r", "cccc-53-910": "09-i", "cccc-48-838": "30-c", "cccc-48-844": "30-i", "cccc-9-175": "04-r", "cccc-9-181": "04-i", "cccc-44-805": "17-i", "cccc-43-781": "28-i", "cccc-41-738": "06-i", "cccc-38-677": "01-i", "cccc-36-631": "18-r", "cccc-36-637": "18-i", "cccc-34-584": "25-r", "cccc-34-590": "25-i", "cccc-32-548": "21-m", "cccc-40-693": "05-a", "cccc-40-695": "05-b", "cccc-40-701": "05-c", "cccc-40-705": "05-d", "cccc-40-708": "05-f", "cccc-17-231": "23-b", "cccc-17-237": "23-c", "cccc-17-245": "23-e", "cccc-42-744": "29-a", "cccc-42-746": "29-b", "cccc-42-755": "29-c", "cccc-42-757": "29-d", "cccc-6-895": null, "cccc-15-387": "16-p", "cccc-15-388": "16-q", "cccc-15-392": "16-i", "cccc-15-396": "16-m", "cccc-18-365": "02-r", "cccc-18-371": "02-i", "cccc-28-60": "07-r", "cccc-28-66": "07-i", "cccc-10-455": "08-r", "cccc-10-461": "08-i", "cccc-23-162": "11-i", "cccc-23-156": "11-m", "cccc-39-688": "12-s", "cccc-39-690": "12-i", "cccc-20-204": "13-r", "cccc-20-210": "13-i", "cccc-33-571": "14-s", "cccc-33-574": "14-i", "cccc-12-405": "15-r", "cccc-12-411": "15-i", "cccc-21-339": "19-r", "cccc-21-345": "19-i", "cccc-26-85": "20-r", "cccc-26-91": "20-i", "cccc-29-511": "22-i", "cccc-29-517": "22-s", "cccc-13-813": "27-i", "cccc-13-819": "27-m", "cccc-15-386": "16", "cccc-7-503": "24", "cccc-7-477": "24-p", "cccc-7-478": "24-c", "cccc-7-482": "24-r", "cccc-7-485": "24-q", "cccc-7-489": "24-s", "cccc-4-26": "10-r"};
