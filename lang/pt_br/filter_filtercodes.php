<?php
// This file is part of FilterCodes for Moodle - https://moodle.org/
//
// FilterCodes is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// FilterCodes is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Brazilian Portuguese language pack for FilterCodes
 *
 * @package    filter_filtercodes
 * @category   string
 * @copyright  2017-2026 TNG Consulting Inc. - www.tngconsulting.ca
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowedurlschemes'] = 'Esquemas de URL permitidos';
$string['allowedurlschemes_desc'] = 'Lista de esquemas de URL (protocolos) que o FilterCodes permitirá nos links que gera, como os da tag {button}. Informe um esquema por linha, sem os dois-pontos, por exemplo <code>https</code> ou <code>mailto</code>. Links relativos, que não têm esquema, são sempre permitidos. Se você deixar esta lista vazia, nenhum esquema de URL será permitido e apenas links relativos funcionarão.<br><br><strong>Atenção:</strong> adicionar <code>javascript</code>, ou qualquer outro esquema capaz de executar código, permite que qualquer pessoa que possa editar conteúdo crie links que executam scripts no navegador de quem clicar neles. Isso é um risco de segurança. Só adicione esses esquemas se você confiar plenamente em todos que podem criar ou editar conteúdo filtrado no seu site.';
$string['allowhiddencoursetags'] = 'Descrever cursos ocultos';
$string['allowhiddencoursetags_desc'] = 'Se ativado, as tags que aceitam o ID de um curso, como {coursename id}, {coursesummary id}, {coursestartdate id} e {courseenddate id}, também descreverão cursos ocultos para os estudantes. Ative esta opção se você divulga um curso oculto dentro de outro curso, por exemplo um curso de continuação que só fica disponível após a conclusão de um anterior. Se desativado, os cursos ocultos só são descritos para os usuários que têm permissão para vê-los.';
$string['brief'] = 'Resumido';
$string['cachedef_scrape'] = 'Conteúdo remoto obtido pela tag scrape';
$string['categorycardshowpic'] = 'Exibir fundo de {categorycards}';
$string['categorycardshowpic_desc'] = 'Se ativado, exibirá uma cor ou padrão de fundo para a tag {categorycards}, semelhante às imagens dos cursos, quando nenhuma imagem for especificada.';
$string['chartprogressbarlabel'] = '{$a->label}: {$a->value}';
$string['contentmissing'] = '<p>[O conteúdo está faltando. Avise o administrador do site.]</p>';
$string['coursecardsbyenrol'] = 'Máximo de cartões em {coursecardsbyenrol}.';
$string['coursecardsbyenrol_desc'] = 'Número máximo de cartões de curso a exibir na tag {coursecardsbyenrol}. Defina como zero para não ter limite (não recomendado).';
$string['coursecardsformat'] = 'Layout dos cartões de curso';
$string['coursecardsformat_desc'] = 'Exibir {coursecards}, {coursecardsbyenrol} e {mycoursescards} de uma destas formas:<br>
<ul>
<li><strong>Vertical</strong>: imagem do curso acima do nome do curso.</li>
<li><strong>Horizontal</strong>: imagem do curso à esquerda do nome, da categoria e do resumo; ou</li>
<li><strong>Lista</strong> em tabela: nome do curso, categoria e resumo.</li>
</ul>';
$string['coursecontactlinktype'] = 'Tipo de link do contato';
$string['coursecontactlinktype_desc'] = 'Escolha o tipo de link usado no link do contato nas tags {coursecontacts}.';
$string['coursecontactshowdesc'] = 'Exibir a descrição do perfil do contato.';
$string['coursecontactshowdesc_desc'] = 'Se ativado, exibirá a descrição do perfil do contato nas tags {coursecontacts}.';
$string['coursecontactshowpic'] = 'Exibir foto do contato';
$string['coursecontactshowpic_desc'] = 'Se ativado, exibirá a foto do perfil do contato nas tags {coursecontacts}.';
$string['defaultemail'] = '';
$string['defaultfirstname'] = '';
$string['defaultsurname'] = '';
$string['defaultusername'] = '';
$string['disabled_customnav_description'] = '<strong>Observação sobre o suporte ao menu personalizado</strong> - Para ativar o suporte ao FilterCodes no menu personalizado do seu site Moodle, talvez seja necessário personalizar o seu tema ou o núcleo do Moodle. <a href="https://github.com/michael-milette/moodle-filter_filtercodes#filtercodes-in-a-custom-menu">Informações sobre como adicionar suporte ao FilterCodes em menus personalizados</a>.';
$string['enable_scrape'] = 'Suporte à tag scrape';
$string['enable_scrape_description'] = 'Ativa a tag scrape. Usuários que podem criar conteúdo filtrado passam a poder fazer o servidor Moodle requisitar as URLs HTTP/HTTPS públicas permitidas.';
$string['enable_sesskey'] = 'Suporte à tag sesskey';
$string['enable_sesskey_description'] = 'Ativa a tag sesskey em todo o site. Este recurso permanece desativado nos fóruns mesmo quando ativado globalmente.';
$string['escapebraces'] = 'Escapar tags';
$string['escapebraces_desc'] = 'Quando esta opção está marcada, você pode exibir tags do FilterCodes sem que elas sejam interpretadas por este filtro, envolvendo a tag em [ colchetes ]. Isso é muito útil ao criar documentação sobre o FilterCodes para os professores e criadores de cursos do seu site Moodle.<br><br>Exemplo: [{fullname}] não exibirá o nome completo do usuário, e sim a própria tag {fullname}, sem os colchetes.';
$string['filtername'] = 'Filter Codes';
$string['formcheckin'] = '
<form action="{wwwroot}/local/contact/index.php" method="post" class="cf check-in">
    <fieldset>
        <input type="hidden" id="subject" name="subject" value="Presente!">
        <input type="hidden" id="sesskey" name="sesskey" value="">
        <script>document.getElementById("sesskey").value = M.cfg.sesskey;</script>
        {recaptcha}
    </fieldset>
    <div>
        <input type="submit" name="submit" id="submit" value="Estou aqui!">
    </div>
</form>';
$string['formcontactus'] = '
<form action="{wwwroot}/local/contact/index.php" method="post" class="cf contact-us">
    <fieldset>
        <div class="form-group">
            <label for="name" id="namelabel" class="d-block">Seu nome <strong class="required">(obrigatório)</strong></label>
            <input id="name" name="name" type="text" size="57" maxlength="45" pattern="[A-zÀ-ž]([A-zÀ-ž\s]){2,}"
                    title="Mínimo de 3 letras ou espaços." required="required" {readonly}{ifloggedin} disabled{/ifloggedin} value="{fullname}">
        </div>
        <div class="form-group">
            <label for="email" id="emaillabel" class="d-block">Endereço de email <strong class="required">(obrigatório)</strong></label>
            <input id="email" name="email" type="email" size="57" maxlength="60"
                    required="required" {readonly}{ifloggedin} disabled{/ifloggedin} value="{email}">
        </div>
        <div class="form-group">
            <label for="subject" id="subjectlabel" class="d-block">Assunto <strong class="required">(obrigatório)</strong></label>
            <input id="subject" name="subject" type="text" size="57" maxlength="80" minlength="5"
                    title="Mínimo de 5 caracteres." required="required">
        </div>
        <div class="form-group">
            <label for="message" id="messagelabel" class="d-block">Mensagem <strong class="required">(obrigatório)</strong></label>
            <textarea id="message" name="message" rows="5" cols="58" minlength="5"
                    title="Mínimo de 5 caracteres." required="required"></textarea>
        </div>
        <input type="hidden" id="sesskey" name="sesskey" value="">
        <script>document.getElementById("sesskey").value = M.cfg.sesskey;</script>
        {recaptcha}
    </fieldset>
    <div>
        <input type="submit" name="submit" id="submit" value="Enviar">
    </div>
</form>';
$string['formcourserequest'] = '
<form action="{wwwroot}/local/contact/index.php" method="post" class="cf new-course-request">
    <fieldset>
        <div class="form-group">
            <label for="name" id="namelabel" class="d-block">Seu nome <strong class="required">(obrigatório)</strong></label>
            <input id="name" name="name" type="text" size="57" maxlength="45" pattern="[A-zÀ-ž]([A-zÀ-ž\s]){2,}"
                    title="Mínimo de 3 letras ou espaços." required="required" {readonly}{ifloggedin} disabled{/ifloggedin} value="{fullname}">
        </div>
        <div class="form-group">
            <label for="email" id="emaillabel" class="d-block">Endereço de email <strong class="required">(obrigatório)</strong></label>
            <input id="email" name="email" type="email" size="57" maxlength="60" required="required" {readonly}{ifloggedin} disabled{/ifloggedin} value="{email}">
        </div>
        <div class="form-group">
            <label for="new_course_name" id="new_course_namelabel" class="d-block">Nome proposto para o novo curso <strong class="required">(obrigatório)</strong></label>
            <input id="new_course_name" name="new_course_name" type="text" size="57" maxlength="80" minlength="5"
                    title="Mínimo de 5 caracteres." required="required">
        </div>
        <div class="form-group">
            <label for="description" id="descriptionlabel" class="d-block">Descrição do curso <strong class="required">(obrigatório)</strong></label>
            <textarea id="description" name="description" rows="5" cols="58" minlength="5"
                    title="Mínimo de 5 caracteres." required="required"></textarea>
        </div>
        <input type="hidden" id="sesskey" name="sesskey" value="">
        <script>document.getElementById("sesskey").value = M.cfg.sesskey;</script>
        {recaptcha}
    </fieldset>
    <div>
        <input type="submit" name="submit" id="submit" value="Enviar solicitação deste curso">
    </div>
</form>
';
$string['formquickquestion'] = '
<form action="{wwwroot}/local/contact/index.php" method="post" class="cf contact-us">
    <fieldset>
        <div class="form-group">
            <label for="subject" id="subjectlabel" class="d-block">Assunto <strong class="required">(obrigatório)</strong></label>
            <input class="block" id="subject" name="subject" type="text" size="57" maxlength="80" minlength="5"
                    title="Mínimo de 5 caracteres." required="required">
        </div>
        <div class="form-group">
            <label for="message" id="messagelabel" class="d-block">Mensagem <strong class="required">(obrigatório)</strong></label>
            <textarea id="message" name="message" rows="5" cols="58" minlength="5"
                    title="Mínimo de 5 caracteres." required="required"></textarea>
        </div>
        <input type="hidden" id="sesskey" name="sesskey" value="">
        <script>document.getElementById("sesskey").value = M.cfg.sesskey;</script>
        {recaptcha}
    </fieldset>
    <div>
        <input type="submit" name="submit" id="submit" value="Enviar">
    </div>
</form>
';
$string['formsupport'] = '
<form action="{wwwroot}/local/contact/index.php" method="post" class="cf support-request">
    <fieldset>
        <div class="form-group">
            <label for="name" id="namelabel" class="d-block">Seu nome <strong class="required">(obrigatório)</strong></label>
            <input id="name" name="name" type="text" size="57" maxlength="45" pattern="[A-zÀ-ž]([A-zÀ-ž\s]){2,}"
                    title="Mínimo de 3 letras ou espaços." required="required" {readonly}{ifloggedin} disabled{/ifloggedin} value="{fullname}">
        </div>
        <div class="form-group">
            <label for="email" id="emaillabel" class="d-block">Endereço de email <strong class="required">(obrigatório)</strong></label>
            <input id="email" name="email" type="email" size="57" maxlength="60" required="required" {readonly}{ifloggedin} disabled{/ifloggedin} value="{email}">
        </div>
        <div class="form-group">
            <label for="subject" id="subjectlabel" class="d-block">Assunto <strong class="required">(obrigatório)</strong></label>
            <select id="subject" name="subject" required="required">
                <option label="Escolha um assunto"></option>
                <option>Não consigo alterar minha senha</option>
                <option>Não consigo acessar o site</option>
                <option value="Suggestion">Tenho uma sugestão</option>
                <option value="Error message">Estou recebendo uma mensagem de erro</option>
                <option value="System error">Algo não está funcionando como deveria</option>
                <option value="Course">Estou com dificuldade para acessar um curso ou algum conteúdo do curso</option>
                <option value="Other reason">Outro (especifique)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="specific_subject" id="specifylabel" class="d-block">Assunto específico ou nome do curso&nbsp;<strong class="required">(obrigatório)</strong></label>
            <input type="text" id="specific_subject" name="specific_subject" size="57" maxlength="80" required="required">
        </div>
        <div class="form-group">
            <label for="url" id="urllabel" class="d-block">Informe o endereço da URL</label>
            <input type="url" id="url" name="url" size="57" maxlength="80" value="{referer}">
        </div>
        <div class="form-group">
            <label for="description" id="descriptionlabel" class="d-block">Descrição e detalhes passo a passo de como reproduzir o problema&nbsp;<strong class="required">(obrigatório)</strong></label>
            <textarea id="description" name="description" rows="5" cols="58" minlength="5"
                    title="Mínimo de 5 caracteres." required="required"></textarea>
        </div>
        <input type="hidden" id="sesskey" name="sesskey" value="">
        <script>document.getElementById("sesskey").value = M.cfg.sesskey;</script>
        {recaptcha}
    </fieldset>
    <div>
        <input type="submit" name="submit" id="submit" value="Enviar pedido de ajuda">
    </div>
</form>';
$string['globaltagcontentdesc'] = 'Este é o conteúdo que a sua tag global irá substituir. Exemplo: se a sua tag se chama "{global_endereco}", essa tag será substituída pelo conteúdo informado neste campo.';
$string['globaltagcontenttitle'] = 'Conteúdo';
$string['globaltagcount'] = 'Número de tags globais.';
$string['globaltagcountdesc'] = 'Selecione o número de tags que você quer definir. Para um desempenho melhor, selecione apenas a quantidade que você realmente vai usar.';
$string['globaltagheadingdesc'] = 'Defina suas próprias tags globais, às vezes também chamadas de blocos globais.';
$string['globaltagheadingtitle'] = 'Tags personalizadas globais';
$string['globaltagnamedesc'] = 'Isto fará parte do nome da sua tag, com o prefixo "global_". Exemplo: se você informar "endereco" aqui, sua tag se chamará {global_endereco}. Deve ser uma única sequência composta apenas de letras. Espaços, números e caracteres especiais não são permitidos.';
$string['globaltagnametitle'] = 'Tag: global_';
$string['hidecompletedcourses'] = 'Ocultar cursos concluídos';
$string['hidecompletedcourses_desc'] = 'Ative para omitir os cursos concluídos das listagens da tag {mycoursesmenu}.';
$string['ifprofilefiedonlyvisible'] = '{ifprofile_field_} apenas visíveis.';
$string['ifprofilefiedonlyvisible_desc'] = 'Quando marcado, restringe a tag {ifprofile_field_...} aos campos de perfil visíveis do usuário. Campos ocultos se comportarão como se estivessem vazios. Se desmarcado, esta tag também poderá verificar campos ocultos.';
$string['moremenu'] = 'Mais';
$string['narrowpage'] = 'Página estreita';
$string['narrowpage_desc'] = 'Ative esta opção para otimizar a exibição das informações se o Moodle estiver usando um tema com largura de página limitada (por exemplo, o Boost no Moodle 4.0 ou posterior).';
$string['nocompletedcourses'] = 'Nenhum dos cursos em que você está inscrito foi marcado como concluído.';
$string['notavailable'] = 'Não disponível';
$string['pagebuilder'] = 'Construtor de páginas';
$string['pagebuilderlink'] = 'https://build.layoutit.com/';
$string['photoeditor'] = 'Editor de fotos';
$string['photoeditorlink'] = 'https://pixlr.com/editor/';
$string['pluginname'] = 'Filter Codes';
$string['privacy:metadata'] = 'O plugin Filter Codes não armazena nenhum dado pessoal de nenhum usuário.';
$string['scrape_allowed_hosts'] = 'Hosts permitidos para a tag scrape';
$string['scrape_allowed_hosts_desc'] = 'Lista opcional de hosts que a tag scrape pode requisitar, separados por vírgula ou por quebra de linha. Deixe em branco para permitir hosts HTTP/HTTPS públicos, sujeitos à segurança de cURL do Moodle. Use hosts exatos, como example.com, ou curingas à esquerda, como *.example.com (corresponde apenas a subdomínios; liste o domínio principal separadamente para incluí-lo).';
$string['scrape_cachettl'] = 'Tempo de vida do cache da tag scrape';
$string['scrape_cachettl_desc'] = 'Por quanto tempo manter em cache o resultado bem-sucedido da tag scrape. Escolha <strong>Desativado</strong> para buscar conteúdo novo a cada exibição da página.';
$string['scrape_cachettl_disabled'] = 'Desativado';
$string['scrape_maxbytes'] = 'Tamanho máximo de resposta da tag scrape';
$string['scrape_maxbytes_desc'] = 'Quantidade máxima de dados a obter em uma requisição da tag scrape. Valores maiores permitem páginas remotas mais longas, mas consomem mais memória e banda durante a exibição da página.';
$string['scrape_show_missing'] = 'Exibir mensagem quando o conteúdo da tag scrape estiver indisponível';
$string['scrape_show_missing_desc'] = 'Quando ativado, exibe a mensagem: {$a} no lugar onde o conteúdo obtido apareceria, caso a requisição falhe ou não retorne nenhum elemento correspondente. Quando desativado (padrão), a tag scrape com falha não exibe nada, preservando o layout da página.';
$string['scrapeheading'] = 'Configurações da tag scrape';
$string['scrapeheadingdesc'] = 'Configure como a tag {scrape} obtém, restringe, armazena em cache e exibe conteúdo HTML remoto.';
$string['showhiddenprofilefields'] = 'Exibir campos de perfil ocultos';
$string['showhiddenprofilefields_desc'] = 'Permite que a tag {profile_field_...} processe todos os campos de perfil, inclusive os ocultos para o usuário.';
$string['sizeb'] = 'B';
$string['sizeeb'] = 'EB';
$string['sizegb'] = 'GB';
$string['sizekb'] = 'KB';
$string['sizemb'] = 'MB';
$string['sizetb'] = 'TB';
$string['sizeyb'] = 'YB';
$string['sizezb'] = 'ZB';
$string['teamcardsformat'] = 'Formato dos cartões da equipe';
$string['teamcardsformat_desc'] = 'Escolha como os membros da equipe aparecerão na tag {teamcards}.<br>
<ul>
<li><strong>Nenhum</strong>: exibe apenas a foto e o nome como um cartão, sem a descrição do usuário.</li>
<li><strong>Ícone</strong>: igual a nenhum, exceto que a descrição do usuário aparece em um balão informativo.</li>
<li><strong>Resumido</strong>: igual a nenhum, mas exibe a descrição abaixo da foto e do nome do usuário.</li>
<li><strong>Detalhado</strong>: formato de lista. Recomendado se os membros da sua equipe costumam ter descrições longas.</li>
</ul>';
$string['teamcardslinktype'] = 'Tipo de link da equipe';
$string['teamcardslinktype_desc'] = 'Escolha o tipo de link usado no link do membro da equipe na tag {teamcards}. Observação: a foto será automaticamente vinculada ao perfil quando o usuário estiver autenticado, independentemente da sua escolha aqui.';
$string['unenrolme'] = 'Cancelar minha inscrição neste curso';
$string['verbose'] = 'Detalhado';
$string['wishlist'] = 'Lista de desejos';
$string['wishlist_add'] = 'Adicionar este curso à lista';
$string['wishlist_nocourses'] = 'Nenhum curso na lista';
$string['wishlist_remove'] = 'Remover este curso da lista';
