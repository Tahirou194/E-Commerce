# Script PowerShell pour télécharger des images d'exemple

# Créer les dossiers s'ils n'existent pas
$productsDir = "public\images\products"
$defaultDir = "public\images\default"

# Images pour les produits
$productImages = @{
    "ordinateur.jpg" = "https://images.unsplash.com/photo-1593642702821-8a495eac15d3?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
    "smartphone.jpg" = "https://images.unsplash.com/photo-1511707171639-5f57fad4cdf6?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
    "chaussures.jpg" = "https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
    "sac.jpg" = "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
    "canape.jpg" = "https://images.unsplash.com/photo-1555041463-a8aa2a3e3c9f?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
    "table.jpg" = "https://images.unsplash.com/photo-1564429090690-a2443937134e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
}

# Images par défaut
$defaultImages = @{
    "ordinateur.jpg" = "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
    "vetement.jpg" = "https://images.unsplash.com/photo-1445205170230-053b83016042?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
    "maison.jpg" = "https://images.unsplash.com/photo-1513694203232-719a280e022f?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
}

# Télécharger les images des produits
Write-Host "Téléchargement des images de produits..."
foreach ($image in $productImages.GetEnumerator()) {
    $outputPath = Join-Path $productsDir $image.Key
    if (-not (Test-Path $outputPath)) {
        Invoke-WebRequest -Uri $image.Value -OutFile $outputPath
        Write-Host "Téléchargé: $($image.Key)"
    } else {
        Write-Host "Existe déjà: $($image.Key)"
    }
}

# Télécharger les images par défaut
Write-Host "`nTéléchargement des images par défaut..."
foreach ($image in $defaultImages.GetEnumerator()) {
    $outputPath = Join-Path $defaultDir $image.Key
    if (-not (Test-Path $outputPath)) {
        Invoke-WebRequest -Uri $image.Value -OutFile $outputPath
        Write-Host "Téléchargé: $($image.Key)"
    } else {
        Write-Host "Existe déjà: $($image.Key)"
    }
}

Write-Host "`nTéléchargement terminé !"
