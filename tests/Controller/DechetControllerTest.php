<?php

namespace App\Tests\Controller;

use App\Entity\Dechet;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DechetControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    private EntityRepository $dechetRepository;
    private string $path = '/dechet/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->dechetRepository = $this->manager->getRepository(Dechet::class);

        foreach ($this->dechetRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Dechet index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->markTestIncomplete();
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'dechet[designation]' => 'Testing',
            'dechet[poids]' => 'Testing',
            'dechet[dateDepot]' => 'Testing',
            'dechet[typeDechet]' => 'Testing',
            'dechet[pointRecyclage]' => 'Testing',
            'dechet[userDepot]' => 'Testing',
            'dechet[transporteur]' => 'Testing',
            'dechet[dechetVendu]' => 'Testing',
        ]);

        self::assertResponseRedirects($this->path);

        self::assertSame(1, $this->dechetRepository->count([]));
    }

    public function testShow(): void
    {
        $this->markTestIncomplete();
        $fixture = new Dechet();
        $fixture->setDesignation('My Title');
        $fixture->setPoids('My Title');
        $fixture->setDateDepot('My Title');
        $fixture->setTypeDechet('My Title');
        $fixture->setPointRecyclage('My Title');
        $fixture->setUserDepot('My Title');
        $fixture->setTransporteur('My Title');
        $fixture->setDechetVendu('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Dechet');

        // Use assertions to check that the properties are properly displayed.
    }

    public function testEdit(): void
    {
        $this->markTestIncomplete();
        $fixture = new Dechet();
        $fixture->setDesignation('Value');
        $fixture->setPoids('Value');
        $fixture->setDateDepot('Value');
        $fixture->setTypeDechet('Value');
        $fixture->setPointRecyclage('Value');
        $fixture->setUserDepot('Value');
        $fixture->setTransporteur('Value');
        $fixture->setDechetVendu('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'dechet[designation]' => 'Something New',
            'dechet[poids]' => 'Something New',
            'dechet[dateDepot]' => 'Something New',
            'dechet[typeDechet]' => 'Something New',
            'dechet[pointRecyclage]' => 'Something New',
            'dechet[userDepot]' => 'Something New',
            'dechet[transporteur]' => 'Something New',
            'dechet[dechetVendu]' => 'Something New',
        ]);

        self::assertResponseRedirects('/dechet/');

        $fixture = $this->dechetRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getDesignation());
        self::assertSame('Something New', $fixture[0]->getPoids());
        self::assertSame('Something New', $fixture[0]->getDateDepot());
        self::assertSame('Something New', $fixture[0]->getTypeDechet());
        self::assertSame('Something New', $fixture[0]->getPointRecyclage());
        self::assertSame('Something New', $fixture[0]->getUserDepot());
        self::assertSame('Something New', $fixture[0]->getTransporteur());
        self::assertSame('Something New', $fixture[0]->getDechetVendu());
    }

    public function testRemove(): void
    {
        $this->markTestIncomplete();
        $fixture = new Dechet();
        $fixture->setDesignation('Value');
        $fixture->setPoids('Value');
        $fixture->setDateDepot('Value');
        $fixture->setTypeDechet('Value');
        $fixture->setPointRecyclage('Value');
        $fixture->setUserDepot('Value');
        $fixture->setTransporteur('Value');
        $fixture->setDechetVendu('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/dechet/');
        self::assertSame(0, $this->dechetRepository->count([]));
    }
}
