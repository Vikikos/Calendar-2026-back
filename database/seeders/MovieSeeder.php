<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Home Alone',
                'synopsis' => 'El joven Kevin McCallister se porta mal la noche antes de ir de viaje a París, por lo que su madre le obliga a dormir en el ático. Al día siguiente y con todas las prisas, la familia va al aeropuerto y se olvida de Kevin.',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BNzNmNmQ2ZDEtMTc1MS00NjNiLThlMGUtZmQxNTg1Nzg5NWMzXkEyXkFqcGc@._V1_.jpg',
            ],
            [
                'title' => 'Noelle',
                'synopsis' => 'A la hija de Kris Kringle le encantan las Navidades y tiene mucho espíritu navideño. A ella le gustaría ser como su hermano Nick, que se convertirá en Santa Claus después de haberlo sido su padre, aunque se le da fatal.',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BY2NmZDUwMzYtZmE1NS00MmE3LWIzMjktYWExYWVlNDg0M2UyXkEyXkFqcGc@._V1_.jpg',
            ],
            [
                'title' => 'Grinch',
                'synopsis' => 'El Grinch, un ser amargado y cascarrabias, desea acabar con la Navidad de una vez por todas. Desde lo alto del monte Crumpit, observa con resentimiento a la familia Quien, que está muy ocupada con sus preparativos navideños.',
                'image_url' => 'https://www.nbc.com/sites/nbcblog/files/styles/scale_862/public/2024/11/the-grinch-2000.jpg',
            ],
            [
                'title' => 'Last Christmas',
                'synopsis' => 'Una mujer joven a la que le persigue la mala suerte acepta trabajar en Navidad en unos almacenes. Este trabajo como elfo de Santa cambiará su suerte, allí Kate conocerá a Tom.',
                'image_url' => 'https://media.traveler.es/photos/6137697068a6ada2592a6c8a/master/w_1600%2Cc_limit/152483.jpg',
            ],
            [
                'title' => 'The Knight Before Christmas',
                'synopsis' => 'Un caballero medieval es transportado al presente, donde se enamora de una profesora de ciencias de un instituto.',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BZTYxMWFlZGYtNmM0ZC00YjNjLTkyYzMtN2M1MDNjYTg2ZmEzXkEyXkFqcGc@._V1_.jpg',
            ],
            [
                'title' => 'A Christmas Prince',
                'synopsis' => 'La Navidad llega temprano para una joven aspirante a periodista cuando es enviada al extranjero para obtener información sobre un príncipe apuesto que está listo para ser rey.',
                'image_url' => 'https://i.insider.com/5a39a169ec1ade4c5e2ab648?width=700',
            ],
            [
                'title' => 'The Princess Switch',
                'synopsis' => 'Una semana antes de Navidad, una duquesa intercambia roles con una repostera de Chicago que se parece exactamente a ella. Durante ese tiempo, ambas encuentran el amor.',
                'image_url' => 'https://www.commonsensemedia.org/sites/default/files/styles/ratio_16_9_large/public/screenshots/csm-movie/the-princess-switch-ss1.jpg',
            ],
            [
                'title' => 'Falling for Christmas',
                'synopsis' => 'Una heredera caprichosa que sufre amnesia tras un accidente de esquí queda al cuidado del dueño de un albergue y su hija.',
                'image_url' => 'https://elcomercio.pe/resizer/v2/ERPM7MBVHBHIBIIYJJQV5OUCFM.png?auth=04fbda36211980a7721a4f0b9405e968203534008416cfdb9588d6e739851fa5&width=1200&height=675&quality=75&smart=true',
            ],
            [
                'title' => 'Jingle Bell Heist',
                'synopsis' => 'Dos extraños se alían para robar unos grandes almacenes de Nueva York en plena campaña navideña, enamorándose por accidente.',
                'image_url' => 'https://readysteadycut.com/wp-content/uploads/2025/11/AAAAQZfs_JJB9cQIVjVI9w5rRcnQrU5rPcHZVPuZ9dZqwxurFiAyMk2vZIE8JUlEBaoHm7PXGN9aaSD8EUXJfolD2S1SgpKaS_iHnYvjrTFUZyaLsuijGWryeTgiA2IAmJl1qG2sQWqTeIIDNHiSXQS8Fnit-1024x576.webp',
            ],
            [
                'title' => 'No Ritmo do Natal',
                'synopsis' => 'Decidida a salvar el club nocturno de sus padres, una bailarina de Broadway monta un espectáculo navideño con elenco masculino en su pueblo… y conoce al chico perfecto.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcShQHwmFYzXqk4Wef_m47npE_UK-rc1HP-kiVG-t8wuGMEMgYMpabsJG64&s=10',
            ],
            [
                'title' => 'Our Little Secret',
                'synopsis' => 'Luego de descubrir que sus actuales parejas son hermanos, dos exnovios despechados deben pasar la Navidad bajo el mismo techo y tratar de fingir que jamás se amaron.',
                'image_url' => 'https://cdn.sortiraparis.com/images/80/69688/1122321-our-little-secret-une-comedie-romantique-avec-lindsay-lohan-et-ian-harding-pour-noel-sur-netflix.jpg',
            ],
            [
                'title' => 'Christmas Inheritance',
                'synopsis' => 'Para conseguir el puesto de directiva de la empresa, su padre desafía a su hija heredera a entregar una carta de Navidad en persona a su ex pareja en su ciudad natal, viajando en autobús, de incógnito y con solo 100 dólares. En su aventura descubrirá lo que de verdad importa.',
                'image_url' => 'https://cdn.apartmenttherapy.info/image/upload/f_auto,q_auto:eco,w_730/at%2Farchive%2Fdc9a880a9fb97814019b354320f5a5e27384dbc5',
            ],
            [
                'title' => 'The Holiday Calendar',
                'synopsis' => 'Abby, una joven fotógrafa con talento, descubre que el viejo calendario de Adviento heredado de su abuelo es capaz de predecir el futuro. Quizás, este objeto mágico podría incluso ayudarla a encontrar el amor.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSqHMjW56gzC1C7b2xzuhVOkFDKUHYRCuV-o9ihCvG6S3dcyr7YHncEHbfM&s=10',
            ],
            [
                'title' => 'Dashing Through the Snow',
                'synopsis' => 'Eddie Garrick es un buen hombre al que no le gusta la Navidad. Cuando está pasando el rato con su hija Charlotte de nueve años en Nochebuena, se hace amigo de un hombre misterioso con un traje rojo llamado Nick.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRUj3dHcpA-O7t9b75FAurFAZcxSVr28CyhvKjel0vDo2kzOPOuri_kTiLv&s=10',
            ],
            [
                'title' => 'Klaus',
                'synopsis' => 'Un simple acto de bondad puede invitar a otro, incluso en lugares lejanos y fríos. Jesper, el nuevo cartero de Smeerensburg, entabla amistad con el juguetero Klaus, derribando un viejo muro.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFKI-B4JN6g8x5Wrq52Rf6TGclQdstESnK-sf5jzNXbFjBvkKvZZRkIhU&s=10',
            ],
            [
                'title' => 'Holidate',
                'synopsis' => 'Hartos de ser los solteros de todas las celebraciones, dos desconocidos deciden acompañarse mutuamente, pero de forma platónica. ¿Se resistirán a la llamada del amor?',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BMDU2YWY0OTAtNTc2Mi00YzQyLWIyNDctMWRkMjA5ZDUzZDFjXkEyXkFqcGdeQWRvb2xpbmhk._V1_.jpg',
            ],
            [
                'title' => 'Champagne Problems',
                'synopsis' => 'Una directiva decidida va a París con la intención de adquirir una marca de champán antes de Navidad… y se enamora por accidente del heredero de este imperio burbujeante.',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BZDk1OTBjNzAtNmY0My00NGNhLTlkZjUtYzU3Zjc3ZmFlNmUxXkEyXkFqcGc@._V1_.jpg',
            ],
            [
                'title' => 'The Polar Express',
                'synopsis' => 'En Nochebuena, un niño se embarca en una aventura mágica hacia el polo norte en el Polar Express, mientras aprende sobre la amistad, la valentía y el espíritu de la Navidad.',
                'image_url' => 'https://spoilertown.com/wp-content/uploads/2025/11/the-polar-express-2004.webp',
            ],
            [
                'title' => 'Oh. What. Fun.',
                'synopsis' => 'Claire Clauster es el pegamento que mantiene unida a su caótica y adorable familia en fiestas. Este año planifica una salida especial, pero su familia comete un error crucial: olvidarse de ella en casa. Cansada y sintiéndose poco valorada, emprende su propia aventura improvisada. Mientras su familia lucha por encontrarla, Claire descubre la magia inesperada de una Navidad que escapa a su control.',
                'image_url' => 'https://m.media-amazon.com/images/S/pv-target-images/44f54ba03c76f3b380251d16f5b167ab898b34aca4cf461bbde49daf8e97329f._SX1080_FMjpg_.jpg',
            ],
            [
                'title' => 'Hot Frosty',
                'synopsis' => 'Cuando, por arte de magia, una joven viuda da vida a un apuesto muñeco de nieve, redescubre la risa y el amor justo a tiempo para las fiestas… y antes de que se derrita.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTJXKM1H24tc26G0E0bJDgZOHlfBSDR3ADQQyrdLLwmSIdrdKV3zXRH340&s=10',
            ],
            [
                'title' => 'Something from Tiffany\'s',
                'synopsis' => 'La vida, como el amor, está llena de sorpresas y regalos inesperados. En la película romántica navideña Algo de Tiffany\'s, la vida de una mujer cambia para siempre por culpa de un anillo de compromiso destinado a otra persona.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTALohNMATxfGIsk8pwskrgC9w0mSMtIS2CrfTScQMxtw&s=10',
            ],
            [
                'title' => 'The Holiday',
                'synopsis' => 'Amanda Woods, una chica americana con una carrera prometedora y que acaba de romper con su novio, e Iris Simpkins, redactora de una popular columna sobre bodas y con poca suerte con los hombres, intercambian sus viviendas durante las Navidades.',
                'image_url' => 'https://i.blogs.es/dc5d3f/navidad/500_333.jpeg',
            ],
            [
                'title' => 'Jingle All the Way',
                'synopsis' => 'Howard Langston es un hombre de negocios que llega tarde a la clase de kárate de su hijo. Para que le perdone promete regalarle lo que pida por Navidad, y el niño le pide un muñeco Turboman. El problema es que el muñeco es el juguete más popular y está agotado en todas las tiendas.',
                'image_url' => 'https://res.cloudinary.com/ybmedia/image/upload/c_crop,h_665,w_1184,x_5,y_118/c_fill,f_auto,h_900,q_auto,w_1600/v1/m/2/7/2777e0fba88809cbec1b54481171bbc119f17c5a/20-facts-might-know-jingle.jpg',
            ],
            [
                'title' => 'Deck the Halls',
                'synopsis' => 'Las fiestas navideñas de un optometrista se ven ensombrecidas por un nuevo vecino que desea que su decoración ilumine tanto que se pueda ver desde el espacio.',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BMTg0NDgxMDIwOF5BMl5BanBnXkFtZTYwMzQyMzg2._V1_.jpg',
            ],
            [
                'title' => 'Four Christmas',
                'synopsis' => 'Brad y Kate, una pareja de San Francisco, que había pensado pasar las Navidades en un lugar exótico, lejos de su familia, se ve obligada a cancelar sus planes y a asistir a cuatro celebraciones familiares en el mismo día.',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BNTA3Mzk5NTc0NV5BMl5BanBnXkFtZTcwMDI1NzMyNw@@._V1_.jpg',
            ],
            [
                'title' => 'The 12 Dates of Christmas',
                'synopsis' => 'Kate tiene una cita a ciegas con un desconocido que acaba saliendo mal. Más tarde, mientras hace unas compras de Navidad, de repente se desmaya y al despertar descubre que aún no ha tenido lugar el encuentro. Es su oportunidad para enmendar su error.',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BZDVlZmNhZTQtZjJiOS00YzAwLWE2ZjEtODdlNWRiYWZiZTk1XkEyXkFqcGc@._V1_.jpg',
            ],
            [
                'title' => 'Guarding Stars',
                'synopsis' => 'Hannah Brooks, una guardaespaldas profesional y práctica, es asignada para proteger al actor Jack Stapleton de una amenaza de acoso. Para mantener el secreto durante las fiestas navideñas en el rancho familiar de Jack en Montana, ambos fingen ser pareja mientras la convivencia complica las cosas',
                'image_url' => 'https://occ-0-2794-2219.1.nflxso.net/dnm/api/v6/6AYY37jfdO6hpXcMjf9Yu5cnmO0/AAAABTdjT9bOGrSmpD7zrfQgS9t_9yY-ULR1-mO3Ua37EwRicgFRqNPX8LcqMDTX-GK-HfDXTCdrCZ74c4V7_4PHGHULYfAr6MFoJaTp.jpg?r=466',
            ],
            [
                'title' => 'Clashing Through the Snow',
                'synopsis' => 'El caos de los desplazamientos navideños obliga a dos compañeros de trabajo rivales a recorrer juntos el país por carretera, lo que dará lugar a una conexión inesperada.',
                'image_url' => 'https://www.hollywoodreporter.com/wp-content/uploads/2026/11/Image-1-e1794324396278.jpg?w=2000&h=1126&crop=1',
            ],
            [
                'title' => 'A Dog\'s Perfect Christmas',
                'synopsis' => 'Una urgencia médica separa a la familia Goss y Winstead, su fiel perro, hará todo lo posible por reunirlos de nuevo antes de Nochebuena.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhgYTE_Rd1GTFVv7Giy4WChdSOJXdkaglNaIM1GnpWKiluTfQtvPhoM5K7&s=10',
            ],
            [
                'title' => 'A Christmas Story Christmas',
                'synopsis' => 'Ralphie regresa a la casa de su infancia para hacer que sus hijos pasen unas Navidades mágicas como las que él vivió de niño. Allí se reencuentra con sus viejos amigos y se reconcilia con los acontecimientos del pasado.',
                'image_url' => 'https://www.thewrap.com/wp-content/uploads/2022/11/rev-1-CSC-11200_High_Res_JPEG.jpg?width=990&height=557&fit=bounds',
            ],
            [
                'title' => '8-Bit Christmas',
                'synopsis' => 'Durante la década de los 80 en Chicago, un niño de 10 años se embarca en una búsqueda para obtener la mejor consola de videojuegos para Navidad.',
                'image_url' => 'https://m.media-amazon.com/images/S/pv-target-images/43fdde3aa4d4bb9e3b883c53379b4a9409a3b393fd3c661088bbd2c35325db26._SX1080_FMjpg_.jpg',
            ],
            [
                'title' => 'A Hollywood Christmas',
                'synopsis' => 'Jessica es una joven y prometedora cineasta de Hollywood, famosa por dirigir películas navideñas. Sin embargo, Christopher, un apuesto ejecutivo de televisión, aparece amenazando con detener la producción de su última película.',
                'image_url' => 'https://statcdn.fandango.com/MPX/image/NBCU_Fandango/635/903/thumb_E0D91B75-5E50-4E21-B450-88082609E2DD.jpg',
            ],
            [
                'title' => 'Holiday Harmony',
                'synopsis' => 'Con solo dos semanas para llegar a la actuación de Nochebuena de iHeartRadio de sus sueños, la cantante y compositora Gail se enfrenta a un grupo de chicos inadaptados que esperan actuar en una Gala de Nochebuena propia.',
                'image_url' => 'https://readysteadycut.com/wp-content/smush-webp/2022/11/holidayharmonyofficialtrailer-ign-blogroll-1668448970517-1024x576.jpeg.webp',
            ],
            [
                'title' => 'The Family McMuller',
                'synopsis' => 'Una familia unida enfrenta desafíos personales y relaciones en cambio constante, poniendo a prueba sus lazos y revelando la complejidad del amor, la lealtad y la convivencia.',
                'image_url' => 'https://assets.mubicdn.net/images/film/456488/image-w856.jpg?1759393340',
            ],
            [
                'title' => 'Too Close for Christmas',
                'synopsis' => 'Cuando Hayley acepta una invitación para pasar la Navidad con los nuevos suegros de su hermana, sus vacaciones aparentemente perfectas dan un giro inesperado cuando el hermano de su cuñado aparece de improviso.',
                'image_url' => 'https://d2a0gza273xfgz.cloudfront.net/508490/uploads/465dcd60-35d9-11eb-8c74-c1dd590c8eff_1200_630.png',
            ],
            [
                'title' => 'A Merry Christmas Miracle',
                'synopsis' => 'Obligado a pasar las fiestas en casa de sus padres, Boyd Mitchler emprende un largo viaje de vuelta a casa con su excéntrico padre para recuperar los regalos de su hijo antes de la mañana de Navidad.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQAR-muY49mFF-hrBrY9UXj2Go8YdQFCJIxRtPnwjr56eGoxquXkG-4JZ4&s=10',
            ],
            [
                'title' => 'The Trouble with Mistletoe',
                'synopsis' => 'Cuando Keane entra en la tienda de mascotas, no reconoce a Willa, la joven dueña a la que rompió el corazón cuando estaban en el instituto. Cuando trata de seducirla, Willa se defiende de otro posible desengaño.',
                'image_url' => 'https://fotografias-nova.atresmedia.com/clipping/cmsimages02/2023/11/02/AA749058-9203-4B0F-B756-7959B9DC95F1/fuente-deseos_70.jpg?crop=1339,753,x0,y0&width=480&height=270&optimize=high&format=webply',
            ],
            [
                'title' => 'Christmas is Cancelled',
                'synopsis' => 'Emma, de 29 años, se entera de que su padre viudo y de 52 años está saliendo con su némesis de la escuela secundaria. Contrariada, la joven se embarca en una loca misión para romper la feliz pareja ante la insistencia de su padre de pasar todos juntos las vacaciones de Navidad.',
                'image_url' => 'https://m.media-amazon.com/images/M/MV5BN2VhZjczNDYtOGUyMy00NDQzLTk0NmEtMmRkNmExZGViY2E0XkEyXkFqcGc@._V1_.jpg',
            ],
            [
                'title' => 'Your Christmas or Mine?',
                'synopsis' => 'Los estudiantes Hayley y James están enamorados y, tras despedirse por Navidad en una estación de tren de Londres, ambos toman la misma decisión en una fracción de segundo: cambiar de tren y darse una sorpresa.',
                'image_url' => 'https://fugitives.com/wp-content/uploads/2022/12/Your-Christmas-or-Mine-Ending-Explained-2022-Romance-Comedy-Film-Jim-OHanlon.jpg',
            ],
            [
                'title' => 'The Nine Kittens of Christmas',
                'synopsis' => 'Marilee regresa a casa desde Miami para pasar las fiestas con su familia. Allí se entera de que Zachary, su antiguo amor, está buscando hogares para una camada de gatitos.',
                'image_url' => 'https://images.justwatch.com/backdrop/336053127/s640/nine-lives-of-holidays.jpg',
            ],
            [
                'title' => 'Santa Claus & Cia',
                'synopsis' => 'Faltan tres días para Navidad y todo marcha viento en popa en el taller de juguetes de Santa Claus. De pronto, Magnus, uno de los elfos de Santa, comienza a sentirse mal y seguidamente caen enfermos los 91.999 elfos restantes.',
                'image_url' => 'https://static2.mediasetplay.mediaset.it/Mediaset_Espana_Production_-_Main/M010852800000100/vod/cimg/2025/02/28/santaclaus-cia-1920x1080-mitele_da39.jpg',
            ],
            [
                'title' => 'Red One',
                'synopsis' => 'Poco antes de las fiestas, Papá Noel desaparece sin dejar rastro y todo indica que lo secuestraron. Con el tiempo en contra, el jefe de seguridad del Polo Norte contrata a un cazarrecompensas para rescatarlo antes de Nochebuena y salvar la Navidad.',
                'image_url' => 'https://hips.hearstapps.com/hmg-prod/images/mea1-2024-ut-230118-masfra-24196rc-672b3f411e9bd.jpg',
            ],
            [
                'title' => 'Santa Tell Me',
                'synopsis' => 'Una carta de Santa Claus obliga a una dise-adora a elegir entre tres pretendientes perfectos.',
                'image_url' => 'https://hallmark.brightspotcdn.com/31/03/d918d62340e2a3c85478c0a48c83/santatellme-0975-rt-rv2.jpg',
            ],
            [
                'title' => 'Dear Santa',
                'synopsis' => 'Cuando un niño le envía su carta de Navidad a Papá Noel con una falta de ortografía crucial, un diabólico Jack Black llega para sembrar el caos durante las fiestas.',
                'image_url' => 'https://www.ks95.com/wp-content/uploads/2024/11/E_DearSanta_110724-1.jpg',
            ],
            [
                'title' => 'My Secret Santa',
                'synopsis' => 'Una madre soltera necesita trabajo. Un resort de esquí necesita un Papá Noel. ¿Podrá Taylor convencer al apuesto heredero del hotel para que la contrate como Papá Noel?',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS40kG_TYXL7OKI2qmnnvSaF61oP16Uc8XNZ05CUlbbYCZtGi_m-Sp2l_iS&s=10',
            ],
        ];

        foreach ($movies as $movie) {
            Movie::updateOrCreate(
                ['title' => $movie['title']],
                $movie
            );
        }
    }
}