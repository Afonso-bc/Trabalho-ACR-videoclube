<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use illuminate\Support\Facades\DB;
use illuminate\Support\Facades\Hash;

class FilmeSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('filmes')->insert([
                'Nome' => "Um Lobisomem americano em Londres",
                'Duração' => "97 min",
                'Preço' => "25 euros",
                'Descriçao' => "Dois estudantes universitários americanos estão a fazer uma viagem a pé pela Grã-Bretanha quando são atacados por um lobisomem, cuja existência é constantemente negada pelos habitantes locais.",
                'Imagem' => "3.jpg",
                'Editora' => "Universal Pictures",
                'for_id' => "1",
]);

DB::table('filmes')->insert([
                'Nome' => "Carros",
                'Duração' => "116 min",
                'Preço' => "80 euros",
                'Descriçao' => "A caminho da maior corrida da sua vida, um carro de corrida arrogante acaba retido numa cidade decadente e descobre que ganhar não é tudo na vida",
                'Imagem' => "2.jpg",
                'Editora' => "Pixar Animation Studios",
                'for_id' => "1",
]);

DB::table('filmes')->insert([
                'Nome' => "Á Espera de um Milagre",
                'Duração' => "189 min",
                'Preço' => "40 euros",
                'Descriçao' => "Um guarda do corredor da morte descobre que um prisioneiro bondoso, sob a sua custódia, possui um dom misterioso.",
                'Imagem' => "1.jpg",
                'Editora' => "Warner Bros. Pictures",
                'for_id' => "1",
]);

DB::table('filmes')->insert([
                'Nome' => "Bruce - O Todo-Poderoso",
                'Duração' => "101 min",
                'Preço' => "15 euros",
                'Descriçao' => "A um repórter queixoso é dada a oportunidade de se colocar no lugar de Deus.",
                'Imagem' => "6.jpg",
                'Editora' => "Universal Pictures",
                'for_id' => "2",
]);

DB::table('filmes')->insert([
                'Nome' => "Wall-E",
                'Duração' => "98 min",
                'Preço' => "25 euros",
                'Descriçao' => "Num futuro em que os humanos abandonaram temporariamente a Terra, um robô compactador de lixo apaixona-se por uma androide voadora e ajuda-a na sua missão de restaurar a esperança na humanidade.",
                'Imagem' => "5.jpg",
                'Editora' => "Walt Disney Studios Motion Pictures",
                'for_id' => "2",
]);

DB::table('filmes')->insert([
                'Nome' => "O Padrinho",
                'Duração' => "175 min",
                'Preço' => "40 euros",
                'Descriçao' => "O patriarca envelhecido de uma dinastia do crime organizado transfere o controlo do seu império clandestino para o seu filho relutante.",
                'Imagem' => "4.jpg",
                'Editora' => "Paramount Pictures",
                'for_id' => "2",
]);

DB::table('filmes')->insert([
                'Nome' => "The Truman Show: A Vida em Directo",
                'Duração' => "103 min",
                'Preço' => "20 euros",
                'Descriçao' => "Um vendedor de seguros começa a suspeitar que toda a sua vida é, na verdade, uma espécie de reality show.",
                'Imagem' => "7.jpg",
                'Editora' => "Paramount Pictures",
                'for_id' => "3",
]);

DB::table('filmes')->insert([
                'Nome' => "Transformers: O Início",
                'Duração' => "104 min",
                'Preço' => "35 euros",
                'Descriçao' => "A história de origem, de Optimus Prime e Megatron — mais conhecidos como inimigos jurados, mas que outrora foram amigos, unidos como irmãos, e que mudaram para sempre o destino de Cybertron.",
                'Imagem' => "8.jpg",
                'Editora' => "Paramount Pictures",
                'for_id' => "3",
]);

DB::table('filmes')->insert([
                'Nome' => "Pulp Fiction",
                'Duração' => "154 min",
                'Preço' => "45 euros",
                'Descriçao' => "As vidas de dois assassinos da máfia, um pugilista, um gangster e a sua mulher, e um par de assaltantes de um restaurante cruzam-se em quatro histórias de violência e redenção.",
                'Imagem' => "9.jpg",
                'Editora' => "Miramax Films",
                'for_id' => "3",
]);
    }
}
