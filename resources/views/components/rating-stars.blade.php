@props(['rating' => null])
<span class="text-orange-400">{{ $rating ? number_format($rating, 1).'/10' : 'Unrated' }}</span>
