<!-- Sidebar -->
<aside class="fixed-sidebar">
    <div class="p-6">
        <nav class="space-y-6">
            <!-- Logo/Brand -->
            <div class="text-center mb-8">
                <h2 class="text-xl font-bold text-white">FlexiSync</h2>
                <p class="text-xs text-blue-100 mt-1">Gestion RH</p>
            </div>

            <!-- Departements Section -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-sm font-semibold text-blue-100 uppercase tracking-wide">
                        Gestion
                    </h3>
                    <a href="{{ route('departements.create') }}" class="inline-flex items-center px-2 py-1 text-xs bg-blue-800 hover:bg-blue-900 text-white rounded transition-colors" title="Ajouter un département">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </a>
                </div>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('departements.index') }}" class="block px-4 py-2 text-sm text-white hover:bg-blue-700 hover:text-white rounded-md transition-colors">
                            Départements
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('freelances.index') }}" class="block px-4 py-2 text-sm text-white hover:bg-blue-700 hover:text-white rounded-md transition-colors">
                            Freelances
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('employes.index') }}" class="block px-4 py-2 text-sm text-white hover:bg-blue-700 hover:text-white rounded-md transition-colors">
                            Employés
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Ressources Section -->
            <div>
                <h3 class="text-sm font-semibold text-blue-100 uppercase tracking-wide mb-3">
                    Ressources
                </h3>
                <ul class="space-y-2">
                    <li>
                        <a href="#schedule" class="block px-4 py-2 text-sm text-white hover:bg-blue-700 hover:text-white rounded-md transition-colors">
                            Planning
                        </a>
                    </li>
                    <li>
                        <a href="#leaves" class="block px-4 py-2 text-sm text-white hover:bg-blue-700 hover:text-white rounded-md transition-colors">
                            Congés
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</aside>
