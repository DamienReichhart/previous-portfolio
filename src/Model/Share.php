<?php

namespace App\Model;

use http\Exception\RuntimeException;

class Share extends Model
{
    protected int $id;
    protected int $postId;
    protected string $imageLink;

    protected function getFieldsList(): array
    {
        return [
            'postId',
            'imageLink',
        ];
    }
    public function getPostId(): int
    {
        return $this->postId;
    }

    public function setPostId(int $postId): void
    {
        $this->postId = $postId;
    }

    public function getImageLink(): string
    {
        return $this->imageLink;
    }

    public function setImageLink(string $imageLink): void
    {
        $this->imageLink = $imageLink;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }



    public function genNewImageLink($css, $html)
    {
        $data = array('html'=>$html,
            'css'=>$css,);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://hcti.io/v1/image");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_USERPWD, "d531ff18-d6ab-4f37-a83e-fd8ca2fbe423" . ":" . "d42de06a-f096-4133-a9c0-c3767f376466");

        $headers = array();
        $headers[] = "Content-Type: application/x-www-form-urlencoded";
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close ($ch);
        $res = json_decode($result,true);

        $this->imageLink = $res['url'];

        $this->save();

    }

}