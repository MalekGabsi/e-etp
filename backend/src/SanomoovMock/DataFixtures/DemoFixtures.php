<?php

// SIMULATION Sanomoov — données 100 % fictives. À supprimer à l'intégration.

namespace App\SanomoovMock\DataFixtures;

use App\Entity\Act;
use App\Entity\ActModality;
use App\Entity\ActSubType;
use App\Entity\ActType;
use App\Entity\Appointment;
use App\Entity\Establishment;
use App\Entity\Etp\EtpProgram;
use App\Entity\Etp\EtpWorkshop;
use App\Entity\Profile;
use App\Entity\ProfileType;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class DemoFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $m): void
    {
        // Nomenclatures (mêmes identifiants qu'en production pour ce qui compte : ETP = 5, Virtuel groupe = 5)
        $types = [1 => 'Patient', 2 => 'Provider', 3 => 'Administrateur'];
        foreach ($types as $id => $label) {
            $types[$id] = new ProfileType($id, $label);
            $m->persist($types[$id]);
        }
        $actType = new ActType(1, 'Accompagnement');
        $m->persist($actType);
        $etp = null;
        foreach ([1 => 'Bilan', 2 => 'Activité physique', 3 => 'Suivi', 4 => 'Nutrition', 5 => 'ETP'] as $id => $label) {
            $st = new ActSubType($id, $actType, $label);
            $m->persist($st);
            $etp = $st;
        }
        $virtualGroup = null;
        foreach ([1 => ['Présentiel individuel', false, false], 2 => ['Présentiel groupe', true, false], 3 => ['Virtuel individuel', false, true], 4 => ['Domicile', false, false], 5 => ['Virtuel groupe', true, true]] as $id => [$t, $c, $v]) {
            $mod = new ActModality($id, $t, $c, $v);
            $m->persist($mod);
            $virtualGroup = $mod;
        }

        $est = new Establishment('Établissement démo (fictif)');
        $m->persist($est);

        $mk = function (string $email, string $first, string $last, int $type, bool $pro) use ($m, $types, $est): Profile {
            $u = (new User())->setEmail($email)->setFirstName($first)->setLastName($last);
            $u->setPassword($this->hasher->hashPassword($u, 'demo1234'));
            $p = (new Profile())->setProfileType($types[$type])->setCurrentProfile(true)->setDefaultProfile(true)->setIsProfessional($pro);
            if ($pro) {
                $p->setEstablishment($est);
            }
            $u->addProfile($p);
            $m->persist($u);
            $m->persist($p);
            return $p;
        };
        $pro = $mk('pro@demo.fr', 'Claire', 'Animatrice', 2, true);
        $alice = $mk('alice@demo.fr', 'Alice', 'Martin', 1, false);
        $bruno = $mk('bruno@demo.fr', 'Bruno', 'Petit', 1, false);
        $mk('chloe@demo.fr', 'Chloé', 'Durand', 1, false); // patiente non inscrite : doit être refusée

        $act = new Act($actType, $etp, $pro, 'Atelier ETP collectif en visio');
        $m->persist($act);

        $start = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->setTime((int) date('H') + 1, 0);
        $appt = (new Appointment())
            ->setProfile($pro)->setAct($act)->setModality($virtualGroup)->setEstablishment($est)
            ->setName('Atelier « Alimentation et cancer »')
            ->setAppDateStart($start)->setAppDateEnd($start->modify('+90 minutes'))->setDuration(90)->setNbPlaces(8)
            ->addPatient($alice)->addPatient($bruno);
        $m->persist($appt);

        // Contenu pédagogique d'exemple (à valider par un professionnel de l'ETP)
        $w = (new EtpWorkshop())->setTitle('Alimentation et cancer')->setEstablishment($est)
            ->setDescription('Repérer les repas équilibrés et parler de ses ressentis autour de l\'alimentation.');
        $w->addVersion([
            ['id' => 'accueil', 'type' => 'emotions', 'title' => 'Météo du jour',
                'question' => 'Comment vous sentez-vous aujourd\'hui ?',
                'options' => [
                    ['id' => 'joie', 'label' => 'Bien', 'emoji' => '😊'],
                    ['id' => 'calme', 'label' => 'Calme', 'emoji' => '😌'],
                    ['id' => 'fatigue', 'label' => 'Fatigué(e)', 'emoji' => '😴'],
                    ['id' => 'inquiet', 'label' => 'Inquiet(e)', 'emoji' => '😟'],
                    ['id' => 'triste', 'label' => 'Triste', 'emoji' => '😢'],
                ]],
            ['id' => 'quiz1', 'type' => 'quiz', 'title' => 'Quiz : les fibres',
                'question' => 'Quels aliments sont riches en fibres ?', 'multiple' => true,
                'options' => [
                    ['id' => 'a', 'label' => 'Lentilles'],
                    ['id' => 'b', 'label' => 'Pain blanc'],
                    ['id' => 'c', 'label' => 'Légumes verts'],
                    ['id' => 'd', 'label' => 'Fromage'],
                ],
                'correct' => ['a', 'c']],
            ['id' => 'photo1', 'type' => 'photolangage', 'title' => 'Photolangage',
                'question' => 'Quelle image représente le mieux un repas plaisir pour vous ?',
                'options' => [
                    ['id' => 'soupe', 'label' => 'Une soupe de légumes', 'emoji' => '🥣'],
                    ['id' => 'poisson', 'label' => 'Poisson et riz', 'emoji' => '🐟'],
                    ['id' => 'salade', 'label' => 'Salade de crudités', 'emoji' => '🥗'],
                    ['id' => 'fruit', 'label' => 'Un fruit de saison', 'emoji' => '🍎'],
                ]],
            ['id' => 'ouverte1', 'type' => 'open-question', 'title' => 'Question ouverte',
                'question' => 'Qu\'est-ce qui vous aide à manger quand vous avez peu d\'appétit ?'],
        ]);
        $m->persist($w);

        $p = (new EtpProgram())->setTitle('Mieux vivre avec son cancer')->setEstablishment($est)
            ->setDescription('Programme d\'exemple fictif.')
            ->setObjectives(['Adapter son alimentation pendant les traitements', 'Exprimer ses ressentis'])
            ->setWorkshops([$w]);
        $m->persist($p);

        $m->flush();
    }
}
