@props([
    'name',
])

<template data-dt-col="{{ $name }}">{{ $slot }}</template>
