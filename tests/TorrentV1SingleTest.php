<?php

include_once 'traits/TorrentFileCommonTrait.php';
include_once 'traits/TorrentFileV1Trait.php';

use Rhilip\Bencode\TorrentFile;
use PHPUnit\Framework\TestCase;

class TorrentV1SingleTest extends TestCase
{
    use TorrentFileCommonTrait;
    use TorrentFileV1Trait;

    protected $protocol = TorrentFile::PROTOCOL_V1;
    protected $fileMode = TorrentFile::FILEMODE_SINGLE;

    protected $infoHashs = [
        TorrentFile::PROTOCOL_V1 => 'd0e710431bed8cb4b1860b9a7a40a20df8de8266',
        TorrentFile::PROTOCOL_V2 => null
    ];

    /**
     * Single-file format
     * [
     *   'info' => [
     *     'attr' => 'hx',
     *     'sha1' => <20 bytes>,
     *   ]
     * ]
     */
    public function testExtendFileAttr() {
        $clone_torrent = clone $this->torrent;
        $clone_torrent->setInfoField('attr', 'hx');
        $clone_torrent->cleanCache()->parse();

        $torrentFileList = $clone_torrent->getFileList();
        $this->assertEquals('hx', $torrentFileList[0]['attr']);
    }

    public function testZeroLengthFile() {
        $clone_torrent = clone $this->torrent;
        $clone_torrent->setInfoField('length', 0);
        $clone_torrent->setInfoField('pieces', '');
        $clone_torrent->cleanCache()->parse();

        $this->assertEquals(TorrentFile::FILEMODE_SINGLE, $clone_torrent->getFileMode());
        $this->assertFalse($clone_torrent->isDirectory());
        $this->assertEquals(1, $clone_torrent->getFileCount());
        $this->assertEquals(0, $clone_torrent->getSize());
    }
}
