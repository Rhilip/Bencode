<?php


use Rhilip\Bencode\Bencode;
use Rhilip\Bencode\TorrentFile;
use PHPUnit\Framework\TestCase;

class TorrentFileTreeSortTest extends TestCase
{

    protected function setUp(): void
    {
        $this->torrent = TorrentFile::load("tests/asserts/test-tree-sort.torrent");
        $this->torrent->parse();
    }

    public function testGetFileTreeByParse()
    {
        $this->assertEquals(
            json_encode([
                'test_tree_sort' => [
                    'file.txt' => 1048576,
                    'z' => [
                        'c.txt' => 1048576,
                    ],
                    'a' => [
                        'd.txt' => 1048576,
                        'c.txt' => 1048576
                    ]
                ]
            ]),
            json_encode($this->torrent->getFileTree())
        );
    }

    public function testGetFileTreeByString()
    {
        $this->assertEquals(
            json_encode([
                'test_tree_sort' => [
                    'a' => [
                        'c.txt' => 1048576,
                        'd.txt' => 1048576
                    ],
                    'file.txt' => 1048576,
                    'z' => [
                        'c.txt' => 1048576,
                    ],
                ]
            ]),
            json_encode($this->torrent->getFileTree(TorrentFile::FILETREE_SORT_STRING))
        );
    }

    public function testGetFileTreeByFolder()
    {
        $this->assertEquals(
            json_encode([
                'test_tree_sort' => [
                    'z' => [
                        'c.txt' => 1048576,
                    ],
                    'a' => [
                        'd.txt' => 1048576,
                        'c.txt' => 1048576
                    ],
                    'file.txt' => 1048576
                ]
            ]),
            json_encode($this->torrent->getFileTree(TorrentFile::FILETREE_SORT_FOLDER))
        );
    }

    public function testGetFileTreeByNatural()
    {
        $this->assertEquals(
            json_encode([
                'test_tree_sort' => [
                    'a' => [
                        'c.txt' => 1048576,
                        'd.txt' => 1048576
                    ],
                    'z' => [
                        'c.txt' => 1048576,
                    ],
                    'file.txt' => 1048576
                ]
            ]),
            json_encode($this->torrent->getFileTree(TorrentFile::FILETREE_SORT_NATURAL))
        );
    }

    private function loadNumericNameTorrent(): TorrentFile
    {
        return TorrentFile::loadFromString(Bencode::encode([
            'info' => [
                'name' => '1999',
                'piece length' => 16384,
                'pieces' => str_repeat('a', 20),
                'files' => [
                    ['length' => 1, 'path' => ['10']],
                    ['length' => 2, 'path' => ['b.txt']],
                    ['length' => 3, 'path' => ['2024', '7']],
                    ['length' => 4, 'path' => ['2024', '12', 'c.txt']],
                    ['length' => 5, 'path' => ['a', 'd.txt']],
                    ['length' => 6, 'path' => ['2023', 'e.txt']],
                    ['length' => 7, 'path' => ['9']],
                ],
            ],
        ]));
    }

    public function testGetFileTreeByFolderKeepsNumericNames()
    {
        $this->assertSame(
            [
                '1999' => [
                    '2024' => [
                        '12' => ['c.txt' => 4],
                        '7' => 3,
                    ],
                    'a' => ['d.txt' => 5],
                    '2023' => ['e.txt' => 6],
                    '10' => 1,
                    'b.txt' => 2,
                    '9' => 7,
                ]
            ],
            $this->loadNumericNameTorrent()->getFileTree(TorrentFile::FILETREE_SORT_FOLDER)
        );
    }

    public function testGetFileTreeByNaturalKeepsNumericNames()
    {
        $this->assertSame(
            [
                '1999' => [
                    '2023' => ['e.txt' => 6],
                    '2024' => [
                        '12' => ['c.txt' => 4],
                        '7' => 3,
                    ],
                    'a' => ['d.txt' => 5],
                    '9' => 7,
                    '10' => 1,
                    'b.txt' => 2,
                ]
            ],
            $this->loadNumericNameTorrent()->getFileTree(TorrentFile::FILETREE_SORT_NATURAL)
        );
    }
}
