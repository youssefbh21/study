<?php
namespace App\Services;

use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory as WordFactory;
use Illuminate\Support\Facades\Log;

class FileProcessingService
{
    public function extractText(string $filePath, string $fileType): string
    {
        try {
            return match(strtolower($fileType)) {
                'pdf'  => $this->extractFromPdf($filePath),
                'docx', 'doc' => $this->extractFromDocx($filePath),
                'pptx', 'ppt' => $this->extractFromPptx($filePath),
                default => ''
            };
        } catch (\Exception $e) {
            Log::error('Text extraction failed', ['file' => $filePath, 'error' => $e->getMessage()]);
            return '';
        }
    }

    private function extractFromPdf(string $filePath): string
    {
        $parser = new PdfParser();
        $pdf = $parser->parseFile($filePath);
        return $pdf->getText();
    }

    private function extractFromDocx(string $filePath): string
    {
        $phpWord = WordFactory::load($filePath);
        $text = '';
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getText')) {
                    $text .= $element->getText() . "\n";
                } elseif (method_exists($element, 'getElements')) {
                    foreach ($element->getElements() as $child) {
                        if (method_exists($child, 'getText')) {
                            $text .= $child->getText() . ' ';
                        }
                    }
                    $text .= "\n";
                }
            }
        }
        return $text;
    }

    private function extractFromPptx(string $filePath): string
    {
        $text = '';
        $zip = new \ZipArchive();
        if ($zip->open($filePath) === true) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (strpos($name, 'ppt/slides/slide') !== false && strpos($name, '.xml') !== false) {
                    $xml = $zip->getFromIndex($i);
                    $xml = str_replace('</a:t>', ' ', $xml);
                    $text .= strip_tags($xml) . "\n";
                }
            }
            $zip->close();
        }
        return $text;
    }
}
