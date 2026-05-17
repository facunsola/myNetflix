<?php

namespace App\Controller\Admin;

use App\Entity\Pelicula;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\Validator\Constraints\File;
use EasyCorp\Bundle\EasyAdminBundle\Form\Type\FileUploadType;
use EasyCorp\Bundle\EasyAdminBundle\Field\FileField;

class PeliculaCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Pelicula::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),

            // Datos básicos
            TextField::new('titulo', 'Título'),
            TextEditorField::new('descripcion', 'Descripción')->hideOnIndex(),
            IntegerField::new('duracionMin', 'Duración (min)'),
            DateField::new('fechaEstreno', 'Fecha de Estreno'),

            // ARRAYS: EasyAdmin te mostrará un botón para añadir etiquetas
            ArrayField::new('generos', 'Géneros'),
            ArrayField::new('audios', 'Idiomas de Audio'),

            // SUBIDA DE LA PORTADA (Imagen)
            ImageField::new('portadaUrl', 'Portada')
                ->setBasePath('uploads/portadas') // Ruta para leerla en la web
                ->setUploadDir('public/uploads/portadas') // Ruta donde se guarda físicamente
                ->setUploadedFileNamePattern('[randomhash].[extension]') // Renombra el archivo para evitar duplicados
                ->setRequired($pageName === Crud::PAGE_NEW),

            // SUBIDA DEL VÍDEO (Forma correcta y nativa)
            FileField::new('rutaArchivo', 'Archivo de Video (MP4)')
                ->setBasePath('uploads/videos')
                ->setUploadDir('public/uploads/videos')
                ->setUploadedFileNamePattern('[randomhash].[extension]')
                ->setRequired($pageName === Crud::PAGE_NEW),

            TextField::new('formatoVideo', 'Formato (ej. mp4)')->setRequired(true),
        ];
    }
}
