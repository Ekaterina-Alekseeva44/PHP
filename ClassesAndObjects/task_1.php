<?php

class TelegraphText
{
    public string $title;
    public string $text;
    public string $author;
    public string $published;
    public string $slug;
    const FILE_EXTENSION = '.txt';


    public function __construct(string $title, string $author, string $text)
    {
        $this->title = $title;
        $this->text = $text;
        $this->author = $author;
        $this->published = date('Y-m-d H:i:s');
        $this->slug = str_replace(' ', '-', $title);
    }

    public function storeText(): string
    {
        $data = [
            'text' => $this->text,
            'title' => $this->title,
            'author' => $this->author,
            'published' => $this->published
        ];

        $serializedData = serialize($data);
        file_put_contents($this->slug . self::FILE_EXTENSION, $serializedData);

        return $this->slug;
    }

    static function loadText(string $slug): ?TelegraphText
    {
        $filename = $slug . self::FILE_EXTENSION;
        if (file_exists($filename)) {
            $fileContent = file_get_contents($filename);
            if ($fileContent) {
                $data = unserialize($fileContent);
                $textObject = new TelegraphText($data['title'], $data['author'], $data['text']);
                $textObject->published = $data['published'];
                $textObject->slug = $slug;
                return $textObject;
            }
        }
        return null;
    }

    public function editText(string $title, string $text)
    {
        $this->title = $title;
        $this->text = $text;
    }
}


$objectTelegraphText = new TelegraphText(
    'Заголовок текста',
    'Текст',
    'Имя автора'
);

$text = new TelegraphText(
    'Заголовок текста',
    'Текст',
    'Имя автора'  
);

$slug = $objectTelegraphText->storeText();
$text->editText('Новый заголовок', 'Новый текст');
$newSlug = $text->storeText();

echo $slug;

