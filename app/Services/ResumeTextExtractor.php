<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\IOFactory;

class ResumeTextExtractor
{
    public function extract(string $filePath): string
    {
        //  dd('Extractor reached', $filePath);
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        return match ($extension) {
            'pdf' => $this->extractPdf($filePath),
            'docx', 'doc' => $this->extractDocx($filePath),
            default => ''
        };
    }

    private function extractPdf(string $path): string
    {
        $parser = new Parser();
        $pdf = $parser->parseFile($path);
        $text = $pdf->getText();

        return $text ?? '';
    }

    private function extractDocx(string $path): string
    {
        $text = '';
        $phpWord = IOFactory::load($path);

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getText')) {
                    $text .= $element->getText() . ' ';
                } elseif (method_exists($element, 'getElements')) {
                    foreach ($element->getElements() as $sub) {
                        if (method_exists($sub, 'getText')) {
                            $text .= $sub->getText() . ' ';
                        }
                    }
                }
            }
        }

        return trim($text);
    }
}