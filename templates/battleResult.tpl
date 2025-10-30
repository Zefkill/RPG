{extends file="layout.tpl"}

{block name="content"}
    <div class="container mt-4">
        <h2>Battle Result</h2>

        <!-- Fighter Stats Section -->
        <div class="row">
            <!-- Fighter 1 -->
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{$battle->getFighter1()->getName()}</h5>
                        <p>Health: {$battle->getFighter1OriginalHealth()} ➜ {$battle->getFighter1()->getHealth()}</p>
                        <p>Attack: {$battle->getFighter1()->getAttack()}</p>
                        <p>Defense: {$battle->getFighter1()->getDefense()}</p>
                        <p>Range: {$battle->getFighter1()->getRange()}</p>
                        {if $battle->getFighter1()->getRole() == 'Healer'}
                            <p>Spirit: {$battle->getFighter1()->getOriginalSpirit()} ➜ {$battle->getFighter1()->getSpirit()}</p>
                        {/if}
                        {if $battle->getFighter1()->getRole() == 'Tank'}
                            <p>Shield: {$battle->getFighter1()->getOriginalShield()} ➜ {$battle->getFighter1()->getShield()}</p>
                        {/if}
                        {if $battle->getFighter1()->getRole() == 'Mage'}
                            <p>Mana: {$battle->getFighter1()->getOriginalMana()} ➜ {$battle->getFighter1()->getMana()}</p>
                        {/if}
                        {if $battle->getFighter1()->getRole() == 'Rogue'}
                            <p>Energy: {$battle->getFighter1()->getOriginalEnergy()} ➜ {$battle->getFighter1()->getEnergy()}</p>
                        {/if}
                        {if $battle->getFighter1()->getRole() == 'Warrior'}
                            <p>Rage: {$battle->getFighter1()->getOriginalRage()} ➜ {$battle->getFighter1()->getRage()}</p>
                        {/if}
                    </div>
                </div>
            </div>

            <!-- Fighter 2 -->
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{$battle->getFighter2()->getName()}</h5>
                        <p>Health: {$battle->getFighter2OriginalHealth()} ➜ {$battle->getFighter2()->getHealth()}</p>
                        <p>Attack: {$battle->getFighter2()->getAttack()}</p>
                        <p>Defense: {$battle->getFighter2()->getDefense()}</p>
                        <p>Range: {$battle->getFighter2()->getRange()}</p>
                        {if $battle->getFighter2()->getRole() == 'Healer'}
                            <p>Spirit: {$battle->getFighter2()->getOriginalSpirit()} ➜ {$battle->getFighter2()->getSpirit()}</p>
                        {/if}
                        {if $battle->getFighter2()->getRole() == 'Tank'}
                            <p>Shield: {$battle->getFighter2()->getOriginalShield()} ➜ {$battle->getFighter2()->getShield()}</p>
                        {/if}
                        {if $battle->getFighter2()->getRole() == 'Mage'}
                            <p>Mana: {$battle->getFighter2()->getOriginalMana()} ➜ {$battle->getFighter2()->getMana()}</p>
                        {/if}
                        {if $battle->getFighter2()->getRole() == 'Rogue'}
                            <p>Energy: {$battle->getFighter2()->getOriginalEnergy()} ➜ {$battle->getFighter2()->getEnergy()}</p>
                        {/if}
                        {if $battle->getFighter2()->getRole() == 'Warrior'}
                            <p>Rage: {$battle->getFighter2()->getOriginalRage()} ➜ {$battle->getFighter2()->getRage()}</p>
                        {/if}
                    </div>
                </div>
            </div>
        </div>

        <!-- Battle Log Section -->
        <div class="mt-4">
            <h4>Battle Log</h4>
            <ul class="list-group">
                {foreach from=$battle->getBattleLog() item=logEntry}
                    <li class="list-group-item">{$logEntry}</li>
                {/foreach}
            </ul>
        </div>

        <!-- Battle Control Section -->
        <div class="mt-4">
            <form method="post" action="index.php?page=battleRound">
                <div class="row">
                    <!-- Fighter 1 Attack Selection -->
                    <div class="col-md-6">
                        <label for="fighter1Attack">{$battle->getFighter1()->getName()} Attack:</label>
                        <select name="fighter1Attack" id="fighter1Attack" class="form-control"
                                {if $battle->getFighter1()->getHealth() <= 0}disabled{/if}>
                            <option value="normal">Normal Attack</option>
                            {foreach from=$battle->getFighter1()->getSpecialAttacks() item=attack}
                                <option value="{$attack}">{$attack|capitalize}</option>
                            {/foreach}
                        </select>
                    </div>

                    <!-- Fighter 2 Attack Selection -->
                    <div class="col-md-6">
                        <label for="fighter2Attack">{$battle->getFighter2()->getName()} Attack:</label>
                        <select name="fighter2Attack" id="fighter2Attack" class="form-control"
                                {if $battle->getFighter2()->getHealth() <= 0}disabled{/if}>
                            <option value="normal">Normal Attack</option>
                            {foreach from=$battle->getFighter2()->getSpecialAttacks() item=attack}
                                <option value="{$attack}">{$attack|capitalize}</option>
                            {/foreach}
                        </select>
                    </div>
                </div>

                <!-- Fight Round Button -->
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary"
                            {if $battle->getFighter1()->getHealth() <= 0 || $battle->getFighter2()->getHealth() <= 0}disabled{/if}>
                        Fight Round
                    </button>
                </div>
            </form>
        </div>

        <!-- Reset Health Button -->
        <div class="mt-3">
            <form method="post" action="index.php?page=resetHealth">
                <button type="submit" class="btn btn-warning">Reset Health</button>
            </form>
        </div>

        <!-- Navigation Buttons -->
        <div class="mt-4">
            <a href="index.php?page=battleForm" class="btn btn-secondary">Back to Battle Form</a>
            <a href="index.php?page=characterList" class="btn btn-secondary">Back to Character List</a>
        </div>
    </div>
{/block}