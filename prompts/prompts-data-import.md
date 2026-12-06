# Prompts utilisés pour l'ajout de données:

1. Conversion de l'ancien trombinoscope HTML et format XML d'importation.

I want you to transform a code document. I have this list of HTML elements. I want to extract that same information but in an XML format, that can get imported into WordPress.

Here is the code for one person: 

```html
<div id="hanks_tom" noPic class="GR"> <img src="images/Hanks_tom.jpg"> <p class="tags"><span class="GR">GR</span></p>                                                                                        <p class="name"> <span class="firstName">Tom</span>            <span class="lastName">Hanks</span></p> <p class="description">&nbsp;</p></div><!-- .person -->
```

Here is the XML output I want for Tom Hanks: 

```xml
  <item>
        <title><![CDATA[Tom Hanks]]></title>
        <link>https://dev25.eracom.ch/trombinoscope/3973/</link>
        <pubDate>Fri, 14 Nov 2025 14:00:18 +0000</pubDate>
        <dc:creator><![CDATA[ID421]]></dc:creator>
        <guid isPermaLink="false">https://dev25.eracom.ch/?post_type=trombinoscope&#038;p=3973</guid>
        <description></description>
        <content:encoded><![CDATA[]]></content:encoded>
        <excerpt:encoded><![CDATA[]]></excerpt:encoded>
        <wp:post_id>3973</wp:post_id>
        <wp:post_date><![CDATA[2025-11-14 15:00:18]]></wp:post_date>
        <wp:post_date_gmt><![CDATA[2025-11-14 14:00:18]]></wp:post_date_gmt>
        <wp:post_modified><![CDATA[2025-11-14 15:00:34]]></wp:post_modified>
        <wp:post_modified_gmt><![CDATA[2025-11-14 14:00:34]]></wp:post_modified_gmt>
        <wp:comment_status><![CDATA[closed]]></wp:comment_status>
        <wp:ping_status><![CDATA[closed]]></wp:ping_status>
        <wp:post_name><![CDATA[3973]]></wp:post_name>
        <wp:status><![CDATA[publish]]></wp:status>
        <wp:post_parent>0</wp:post_parent>
        <wp:menu_order>0</wp:menu_order>
        <wp:post_type><![CDATA[trombinoscope]]></wp:post_type>
        <wp:post_password><![CDATA[]]></wp:post_password>
        <wp:is_sticky>0</wp:is_sticky>
            <category domain="filiere" nicename="gr"><![CDATA[Graphiste]]></category>
                        <wp:postmeta>
        <wp:meta_key><![CDATA[_edit_last]]></wp:meta_key>
        <wp:meta_value><![CDATA[32]]></wp:meta_value>
        </wp:postmeta>
                            <wp:postmeta>
        <wp:meta_key><![CDATA[prenom]]></wp:meta_key>
        <wp:meta_value><![CDATA[Tom]]></wp:meta_value>
        </wp:postmeta>
                            <wp:postmeta>
        <wp:meta_key><![CDATA[_prenom]]></wp:meta_key>
        <wp:meta_value><![CDATA[field_690dfb465ce89]]></wp:meta_value>
        </wp:postmeta>
                            <wp:postmeta>
        <wp:meta_key><![CDATA[nom_de_famille]]></wp:meta_key>
        <wp:meta_value><![CDATA[Hanks ]]></wp:meta_value>
        </wp:postmeta>
                            <wp:postmeta>
        <wp:meta_key><![CDATA[_nom_de_famille]]></wp:meta_key>
        <wp:meta_value><![CDATA[field_690dfb804517b]]></wp:meta_value>
        </wp:postmeta>
                            <wp:postmeta>
        <wp:meta_key><![CDATA[photo]]></wp:meta_key>
        <wp:meta_value><![CDATA[3716]]></wp:meta_value>
        </wp:postmeta>
                            <wp:postmeta>
        <wp:meta_key><![CDATA[_photo]]></wp:meta_key>
        <wp:meta_value><![CDATA[field_690dfb9b4517c]]></wp:meta_value>
        </wp:postmeta>
                            <wp:postmeta>
        <wp:meta_key><![CDATA[fonction]]></wp:meta_key>
        <wp:meta_value><![CDATA[]]></wp:meta_value>
        </wp:postmeta>
                            <wp:postmeta>
        <wp:meta_key><![CDATA[_fonction]]></wp:meta_key>
        <wp:meta_value><![CDATA[field_690dfbbe4517d]]></wp:meta_value>
        </wp:postmeta>
    </item>
``` 
    
Questions de clarification posées par l'IA: 

1. **Category full names.** Your example maps GR → Graphiste (nicename gr). But the file has many more codes I can't reliably expand on my own: ES, ID, PA, RP, CV, IG, CG, MP, EPH, plus DIR (label "Dir."), ADMIN (label "Admin"), STAFF (label "École"). Could you give me the full name for each code (or confirm that the short label shown in the <span> tags, e.g. "Dir.", "Admin", "École", is what should be used as-is)?
2. **Photo attachment IDs.** WordPress needs a real media-library attachment ID for the photo/_photo postmeta (your example uses 3716 for a noPic person, presumably a placeholder image already in the library). I have no way to know:
- the attachment ID for the shared "no photo" placeholder (should I reuse 3716 for every noPic entry?)
- the attachment IDs for people who do have a real photo (images/xxx.jpg) — these depend on however those images get uploaded to WordPress, which I have no visibility into.
Do you already have a filename→attachment-ID mapping, or should I leave the photo meta blank/a placeholder for entries with real photos so you can fill them in after uploading?
3: **Post IDs, dates, author.** For wp:post_id/link/guid, should I auto-generate sequential numbers (and if so, starting where?), or leave placeholder text for WordPress to assign new IDs on import? Should all entries share one fixed pubDate/post_date (e.g., today), and should dc:creator/_edit_last stay as ID421/32 for every entry?

### Answers:

Category full names: these are the categories that must be mapped:
GR-> Graphiste (nicename: gr)
Dir -> Direction (nicename: dir)
CV -> Création Vêtements (nicename: cv)
ID -> Interactive Media Designer (nicename: id)

For the others, just use the label (e.g. ES) both as name and nicename.

2: For the photo attachment IDs, just ignore them. Don't include the photo fields. Dont use the noPic.

Post ID: start at 4080

Result: the AI creates a valid XML file.