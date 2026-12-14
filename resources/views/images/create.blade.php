<x-layout.app title="Soumettre une image">
    <x-form.card title="Soumettre une image" class="mx-auto max-w-3xl">
        <x-slot:subtitle>
            Partagez une fractale générée avec la bibliothèque FractaLens.
        </x-slot:subtitle>

        <form method="POST" action="{{ route('images.store') }}" enctype="multipart/form-data">
            @csrf

            <x-form.input name="title" label="Titre" required maxlength="255" autofocus/>
            <x-form.textarea name="description" label="Description" rows="4" required maxlength="2000"/>
            <x-form.textarea name="command_line" label="Ligne de commande" rows="2" required maxlength="1000"
                             class="font-mono"
                             help="La commande FractaLens utilisée pour générer l'image."/>

            <div class="grid gap-x-4 sm:grid-cols-3">
                <x-form.input name="width" type="number" label="Largeur (pixels)" required min="1" max="10000"/>
                <x-form.input name="height" type="number" label="Hauteur (pixels)" required min="1" max="10000"/>
                <x-form.select name="category" label="Catégorie" :options="$categories"
                               placeholder="Choisir…" required/>
            </div>

            <div class="grid gap-x-4 sm:grid-cols-2">
                <x-form.input name="thumbnail" type="file" label="Vignette" required accept="image/*"
                              help="PNG, JPEG, GIF ou WebP, 1 Mo maximum."/>
                <x-form.input name="large" type="file" label="Image en grande taille" required accept="image/*"
                              help="PNG, JPEG, GIF ou WebP, 2 Mo maximum."/>
            </div>

            <x-form.button icon="fa-upload">Soumettre l'image</x-form.button>
        </form>
    </x-form.card>
</x-layout.app>
